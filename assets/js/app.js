document.addEventListener('DOMContentLoaded', () => {
    const appRoot = window.APP_ROOT || '';
    const chatToggle = document.getElementById('chatToggle');
    const chatPanel = document.getElementById('chatPanel');
    const chatClose = document.getElementById('chatClose');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const chatMessages = document.getElementById('chatMessages');

    const appendMessage = (message, type) => {
        if (!chatMessages) return;

        let roomId = null;
        let cleanMessage = message;

        // Detect [BOOK:ID] markers from AI bot
        if (type === 'bot') {
            const match = message.match(/\[BOOK:(\d+)\]/);
            if (match) {
                roomId = match[1];
                cleanMessage = message.replace(/\[BOOK:\d+\]/, '').trim();
            }
        }

        const bubble = document.createElement('div');
        bubble.className = `chat-bubble ${type} animate-fade-in`;
        
        if (type === 'bot') {
            // --- Table Parser Logic ---
            // 1. Initial Escape (Prevention of XSS)
            let html = cleanMessage
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');

            // 2. Parse Markdown Tables (Matches rows starting/ending with |)
            const lines = html.split('\n');
            let result = [];
            let inTable = false;
            let tableRows = [];

            for (let line of lines) {
                const trimmed = line.trim();
                if (trimmed.startsWith('|') && trimmed.endsWith('|')) {
                    if (!inTable) { inTable = true; tableRows = []; }
                    // Skip the separator row |---|
                    if (trimmed.includes('---')) continue;
                    
                    const cells = trimmed.split('|').filter(c => c.trim() !== '' || trimmed.indexOf('|') !== trimmed.lastIndexOf('|'));
                    // Note: the leading/trailing | can create empty cells at start/end
                    const cleanCells = trimmed.split('|').map(c => c.trim()).filter((c, i, a) => !(i === 0 && c === '') && !(i === a.length-1 && c === ''));
                    
                    const cellTag = tableRows.length === 0 ? 'th' : 'td';
                    const rowHtml = `<tr>${cleanCells.map(c => `<${cellTag}>${c}</${cellTag}>`).join('')}</tr>`;
                    tableRows.push(rowHtml);
                } else {
                    if (inTable) {
                        result.push(`<table>${tableRows.join('')}</table>`);
                        inTable = false;
                    }
                    result.push(line);
                }
            }
            if (inTable) result.push(`<table>${tableRows.join('')}</table>`);

            // 3. Final Join + Newlines
            bubble.innerHTML = result.join('<br>');
        } else {
            bubble.textContent = cleanMessage;
        }
        
        chatMessages.appendChild(bubble);

        // If AI suggested a room, append a direct booking button
        if (roomId) {
            const cta = document.createElement('div');
            cta.className = 'chat-cta animate-fade-up';
            cta.innerHTML = `
                <a href="${appRoot}book.php?room_id=${roomId}" class="button primary small" style="padding: 8px 16px; font-size: 0.75rem; margin-top: 8px;">
                    Reserve this Room →
                </a>
            `;
            chatMessages.appendChild(cta);
        }

        chatMessages.scrollTop = chatMessages.scrollHeight;
    };

    if (chatToggle && chatPanel) {
        chatToggle.addEventListener('click', () => {
            chatPanel.hidden = !chatPanel.hidden;
            if (!chatPanel.hidden) chatInput.focus();
        });
    }

    if (chatClose && chatPanel) {
        chatClose.addEventListener('click', () => {
            chatPanel.hidden = true;
        });
    }

    if (chatForm && chatInput) {
        chatForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const message = chatInput.value.trim();

            if (!message) return;

            appendMessage(message, 'user');
            chatInput.value = '';

            // Loading state
            const loadingBubble = document.createElement('div');
            loadingBubble.className = 'chat-bubble bot loading';
            loadingBubble.innerHTML = '<span class="spinner"></span>Thinking...';
            chatMessages.appendChild(loadingBubble);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            try {
                const response = await fetch(`${appRoot}api/chatbot.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message }),
                });
                const data = await response.json();
                
                loadingBubble.remove(); // Clear loading state
                appendMessage(data.reply || 'I could not process that request.', 'bot');
            } catch (error) {
                loadingBubble.remove();
                appendMessage('The chatbot is currently unavailable.', 'bot');
            }
        });
    }

    const recommendationForm = document.getElementById('recommendationForm');
    const recommendationResults = document.getElementById('recommendationResults');

    if (recommendationForm && recommendationResults) {
        recommendationForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const formData = new FormData(recommendationForm);
            let data = { rooms: [] };

            try {
                const response = await fetch(`${appRoot}api/recommend.php`, {
                    method: 'POST',
                    body: formData,
                });
                data = await response.json();
            } catch (error) {
                recommendationResults.innerHTML = '<div class="notice">Recommendation service is currently unavailable.</div>';
                return;
            }

            if (!Array.isArray(data.rooms) || data.rooms.length === 0) {
                recommendationResults.innerHTML = '<div class="notice">No matches found. Try a larger budget or fewer guests.</div>';
                return;
            }

            recommendationResults.innerHTML = data.rooms.map((room) => `
                <article class="card">
                    <img class="room-image" src="${room.image_url}" alt="${room.room_type}">
                    <span class="pill">Match score ${room.score}</span>
                    <h3>${room.room_type}</h3>
                    <p>${room.description}</p>
                    <p><strong>${room.price_per_night}</strong> per night</p>
                    <p class="muted">${room.reason}</p>
                    <a class="button primary" href="${appRoot}book.php?room_id=${room.id}">Book now</a>
                </article>
            `).join('');
        });
    }

    const reviewsList = document.getElementById('reviewsList');
    const reviewForm = document.getElementById('reviewForm');
    const reviewFeedback = document.getElementById('reviewFeedback');

    const renderReview = (review) => {
        const created = new Date(review.created_at);
        const dateLabel = Number.isNaN(created.getTime()) ? review.created_at : created.toLocaleDateString();

        return `
            <article class="card review-item">
                <div class="meta-row">
                    <strong>${review.user_name || 'Guest'}</strong>
                    <span class="pill">${review.rating}/5</span>
                </div>
                <p>${review.comment}</p>
                <p class="muted">${dateLabel}</p>
            </article>
        `;
    };

    const setReviewFeedback = (message, isError = false) => {
        if (!reviewFeedback) {
            return;
        }

        reviewFeedback.style.display = 'block';
        reviewFeedback.textContent = message;
        reviewFeedback.className = isError ? 'alert alert-error' : 'alert alert-success';
    };

    const loadReviews = async () => {
        if (!reviewsList) {
            return;
        }

        const roomId = reviewsList.dataset.roomId;
        if (!roomId) {
            return;
        }

        try {
            const response = await fetch(`${appRoot}api/reviews.php?room_id=${encodeURIComponent(roomId)}`);
            const data = await response.json();

            if (!Array.isArray(data.reviews) || data.reviews.length === 0) {
                reviewsList.innerHTML = '<div class="notice">No reviews yet. Be the first to review this room.</div>';
                return;
            }

            reviewsList.innerHTML = data.reviews.map(renderReview).join('');
        } catch (error) {
            reviewsList.innerHTML = '<div class="notice">Could not load reviews right now.</div>';
        }
    };

    if (reviewForm) {
        reviewForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const formData = new FormData(reviewForm);
            const payload = {
                room_id: Number(formData.get('room_id')),
                rating: Number(formData.get('rating')),
                comment: String(formData.get('comment') || '').trim(),
            };

            try {
                const response = await fetch(`${appRoot}api/reviews.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });
                const data = await response.json();

                if (!response.ok) {
                    setReviewFeedback(data.error || 'Failed to submit your review.', true);
                    return;
                }

                setReviewFeedback('Review submitted successfully.');
                reviewForm.reset();
                if (reviewsList && data.review) {
                    const existingEmpty = reviewsList.querySelector('.notice');
                    if (existingEmpty) {
                        reviewsList.innerHTML = '';
                    }
                    reviewsList.insertAdjacentHTML('afterbegin', renderReview(data.review));
                }
            } catch (error) {
                setReviewFeedback('Review service is unavailable right now.', true);
            }
        });
    }

    loadReviews();

    // ── Scroll Animation Observer ──────────────────────────────────────
    // Watches .animate-on-scroll and .grid .card elements.
    // Adds .visible when they enter the viewport to trigger CSS transitions.
    if ('IntersectionObserver' in window) {
        const observerOptions = {
            root: null,           // viewport
            rootMargin: '0px 0px -60px 0px',  // fire 60px before bottom edge
            threshold: 0.12,      // trigger when 12% of the element is visible
        };

        const onIntersect = (entries, observer) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;

                const el = entry.target;
                el.classList.add('visible');

                // Unobserve after animating — no ongoing callbacks needed
                observer.unobserve(el);
            });
        };

        const scrollObserver = new IntersectionObserver(onIntersect, observerOptions);

        // Observe all explicitly tagged elements
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            scrollObserver.observe(el);
        });

        // Observe all cards in grids
        document.querySelectorAll('.grid .card').forEach(el => {
            scrollObserver.observe(el);
        });

        // Re-observe any cards injected dynamically (recommendations, reviews)
        // Use a MutationObserver to catch late-added children
        const gridParents = document.querySelectorAll('.grid');
        if (gridParents.length) {
            const mutationObserver = new MutationObserver(mutations => {
                mutations.forEach(mutation => {
                    mutation.addedNodes.forEach(node => {
                        if (node.nodeType !== 1) return; // only elements
                        if (node.classList.contains('card')) {
                            scrollObserver.observe(node);
                        }
                        // Also catch cards nested inside a fragment
                        node.querySelectorAll?.('.card').forEach(card => {
                            scrollObserver.observe(card);
                        });
                    });
                });
            });

            gridParents.forEach(grid => {
                mutationObserver.observe(grid, { childList: true });
            });
        }
    } else {
        // Fallback for browsers without IntersectionObserver:
        // make everything visible immediately
        document.querySelectorAll('.animate-on-scroll, .grid .card').forEach(el => {
            el.classList.add('visible');
        });
    }
});
