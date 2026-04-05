    </main><!-- /.main-content -->

    <!-- ── AI Chat Widget ── -->
    <div class="chat-widget" aria-label="AI concierge">
        <button class="chat-toggle" id="chatToggle" type="button">AI Concierge</button>
        <div class="chat-panel" id="chatPanel" hidden>
            <div class="chat-header">
                <div>
                    <strong>Grand Vista AI</strong>
                    <small>Powered by Gemini · Always available</small>
                </div>
                <button type="button" class="chat-close" id="chatClose" aria-label="Close">✕</button>
            </div>
            <div class="chat-messages" id="chatMessages">
                <div class="chat-bubble bot">Welcome! I'm your AI concierge. Ask me about rooms, check-in, amenities, or anything you need. 🏨</div>
            </div>
            <form class="chat-form" id="chatForm" autocomplete="off">
                <input type="text" id="chatInput" placeholder="Ask anything…" aria-label="Your message">
                <button type="submit">Send</button>
            </form>
        </div>
    </div>

    <!-- ── FOOTER ── -->
    <footer style="background:linear-gradient(160deg,#1e3a8a 0%,#1d4ed8 60%,#2563eb 100%);color:#fff;padding:56px 0 28px;margin-top:0;">
        <div style="width:min(1200px,calc(100% - 48px));margin:0 auto;">
            <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;padding-bottom:40px;border-bottom:1px solid rgba(255,255,255,0.12);">
                <!-- Brand col -->
                <div>
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                        <div style="width:36px;height:36px;background:rgba(255,255,255,0.15);border-radius:10px;display:grid;place-items:center;font-family:'Plus Jakarta Sans',sans-serif;font-size:0.85rem;font-weight:700;color:#fff;backdrop-filter:blur(8px);">GV</div>
                        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.1rem;font-weight:700;letter-spacing:-0.02em;">Grand Vista</span>
                    </div>
                    <p style="font-size:0.875rem;color:rgba(255,255,255,0.50);line-height:1.75;max-width:260px;">Modern hospitality, intelligently delivered. Your perfect stay starts here.</p>
                </div>
                <!-- Links -->
                <div>
                    <div style="font-size:0.68rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:rgba(255,255,255,0.45);margin-bottom:16px;">Explore</div>
                    <div style="display:grid;gap:10px;">
                        <a href="<?php echo e(site_path('rooms.php')); ?>">Browse Rooms</a>
                        <a href="<?php echo e(site_path('login.php')); ?>">Sign In</a>
                        <a href="<?php echo e(site_path('register.php')); ?>">Create Account</a>
                    </div>
                </div>
                <div>
                    <div style="font-size:0.68rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:rgba(255,255,255,0.45);margin-bottom:16px;">Stay Info</div>
                    <div style="display:grid;gap:10px;font-size:0.875rem;color:rgba(255,255,255,0.5);">
                        <span>Check-in: 2:00 PM</span>
                        <span>Check-out: 11:00 AM</span>
                        <span>24/7 Concierge</span>
                    </div>
                </div>
                <div>
                    <div style="font-size:0.68rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:rgba(255,255,255,0.45);margin-bottom:16px;">Contact</div>
                    <div style="display:grid;gap:10px;font-size:0.875rem;color:rgba(255,255,255,0.5);">
                        <span>hello@grandvista.com</span>
                        <span>+91 98765 43210</span>
                        <span>Mumbai, India</span>
                    </div>
                </div>
            </div>
            <!-- Bottom bar -->
            <div style="padding-top:24px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
                <span style="font-size:0.8rem;color:rgba(255,255,255,0.3);">© <?php echo date('Y'); ?> Grand Vista Hotel. All rights reserved.</span>
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:6px;height:6px;background:#10b981;border-radius:50%;animation:pulse 2s infinite;"></div>
                    <span style="font-size:0.72rem;font-weight:600;letter-spacing:0.06em;text-transform:uppercase;color:rgba(255,255,255,0.4);">AI Concierge Online</span>
                </div>
            </div>
        </div>
    </footer>

</div><!-- /.page-shell -->

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(1.4); }
}
</style>

<script>
window.APP_ROOT = '<?php echo e(site_path('')); ?>';

// ── Scroll-aware topbar ──────────────────────────────────────────
const topbar = document.getElementById('topbar');
if (topbar) {
    const onScroll = () => topbar.classList.toggle('scrolled', window.scrollY > 30);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

// ── Hamburger menu ───────────────────────────────────────────────
const hamburger = document.getElementById('hamburger');
const navMobile = document.getElementById('navMobile');

if (hamburger && navMobile) {
    hamburger.addEventListener('click', () => {
        const isOpen = navMobile.classList.toggle('open');
        hamburger.classList.toggle('open', isOpen);
        hamburger.setAttribute('aria-expanded', String(isOpen));
        document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    // Close on nav link click
    navMobile.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            navMobile.classList.remove('open');
            hamburger.classList.remove('open');
            hamburger.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        });
    });

    // Close on backdrop click (outside nav)
    document.addEventListener('click', e => {
        if (!navMobile.contains(e.target) && !hamburger.contains(e.target)) {
            navMobile.classList.remove('open');
            hamburger.classList.remove('open');
            hamburger.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }
    });
}
</script>
<script src="<?php echo e(site_path('assets/js/app.js')); ?>"></script>
</body>
</html>
