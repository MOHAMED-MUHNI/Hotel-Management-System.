<?php

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Our Rooms | Grand Vista Hotel';
$rooms = pdo()->query('SELECT * FROM rooms WHERE is_available = 1 ORDER BY price_per_night ASC')->fetchAll();
$types = array_unique(array_column($rooms, 'room_type'));

$recommendedRooms = [];
$budget = '';
$guests = '';
$preferredAmenities = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recommend'])) {
    csrf_verify();
    $budget = (float) ($_POST['budget'] ?? 0);
    $guests = (int) ($_POST['guests'] ?? 1);
    $preferredAmenities = trim((string) ($_POST['preferred_amenities'] ?? ''));
    $preferredAmenitiesList = array_filter(array_map('trim', explode(',', $preferredAmenities)), static fn(string $item): bool => $item !== '');
    $recommendedRooms = recommend_rooms(pdo(), $budget, $guests, $preferredAmenitiesList, 4);
}

require __DIR__ . '/includes/header.php';
?>

<!-- ── Page Title Bar ── -->
<div style="background:var(--forest);padding:64px 0 40px;">
    <div class="section-inner">
        <span class="section-label" style="color:var(--gold-light);">Accommodations</span>
        <h1 class="section-title" style="color:var(--cream);margin-bottom:8px;">Rooms &amp; <em>Suites</em></h1>
        <p class="lead" style="color:rgba(245,240,232,0.5);max-width:480px;">Discover spaces designed for rest, inspiration, and the quiet joy of being somewhere beautiful.</p>
    </div>
</div>

<!-- ── AI Recommendation ── -->
<div class="section-inner" style="margin-top:32px;margin-bottom:0;">
    <button class="recommend-toggle" id="recommendToggle" type="button" aria-expanded="false">
        <span>✦ &nbsp;AI Room Recommendation — let us find your perfect match</span>
        <span class="arrow">›</span>
    </button>
    <div class="recommend-body <?php echo $recommendedRooms ? 'visible' : ''; ?>" id="recommendBody">
        <?php if ($recommendedRooms): ?>
            <p style="font-size:0.78rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--gold);margin-bottom:4px;">Your top matches</p>
            <div class="grid rooms" id="recommendationResults">
                <?php foreach ($recommendedRooms as $room): ?>
                    <article class="card">
                        <div class="room-image-wrap">
                            <img class="room-image" src="<?php echo e($room['image_url'] ?: room_image($room['room_type'])); ?>" alt="<?php echo e($room['room_type']); ?>">
                            <span class="room-type-badge">Score <?php echo e($room['score']); ?></span>
                        </div>
                        <div class="card-body">
                            <h3><?php echo e($room['room_type']); ?></h3>
                            <p><?php echo e($room['description']); ?></p>
                            <p style="font-size:0.78rem;letter-spacing:0.08em;color:var(--gold);margin-bottom:16px;"><?php echo e($room['reason']); ?></p>
                            <div class="card-footer">
                                <div class="price-tag">
                                    <strong><?php echo money($room['price_per_night']); ?></strong>
                                    <span>per night</span>
                                </div>
                                <a class="button dark" href="book.php?room_id=<?php echo e($room['id']); ?>">Reserve</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <form id="recommendationForm" method="post">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="recommend" value="1">
                <div class="split">
                    <div class="form-group">
                        <label>Budget per night (₹)</label>
                        <input type="number" name="budget" placeholder="e.g. 5000" value="<?php echo e($budget); ?>" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Number of guests</label>
                        <input type="number" name="guests" placeholder="e.g. 2" value="<?php echo e($guests ?: 1); ?>" min="1" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Preferred amenities (optional, comma-separated)</label>
                    <input type="text" name="preferred_amenities" placeholder="e.g. Wi-Fi, breakfast, minibar" value="<?php echo e($preferredAmenities); ?>">
                </div>
                <button class="button primary" type="submit" id="recommendBtn">Find My Room</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- ── Filter Bar ── -->
<section class="section" style="padding-top:32px;padding-bottom:0;">
    <div class="section-inner">
        <div class="filter-bar" id="filterBar">
            <input type="text" id="filterSearch" placeholder="Search rooms…" aria-label="Search">
            <select id="filterType" aria-label="Room type">
                <option value="">All room types</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?php echo e(strtolower($type)); ?>"><?php echo e($type); ?></option>
                <?php endforeach; ?>
            </select>
            <select id="filterPrice" aria-label="Sort by">
                <option value="asc">Price: Low → High</option>
                <option value="desc">Price: High → Low</option>
            </select>
            <button type="button" id="filterReset">Reset</button>
        </div>
    </div>
</section>

<!-- ── Room Grid ── -->
<section class="section" style="padding-top:24px;">
    <div class="section-inner">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
            <h2 style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:400;color:var(--muted);letter-spacing:0.06em;">
                Showing <span id="roomCount"><?php echo count($rooms); ?></span> rooms
            </h2>
        </div>

        <div class="grid rooms" id="roomGrid">
            <?php foreach ($rooms as $room): ?>
                <article class="card"
                    data-type="<?php echo e(strtolower($room['room_type'])); ?>"
                    data-price="<?php echo e($room['price_per_night']); ?>"
                    data-search="<?php echo e(strtolower($room['room_type'] . ' ' . $room['description'] . ' ' . $room['amenities'])); ?>">
                    <div class="room-image-wrap">
                        <img class="room-image"
                             src="<?php echo e($room['image_url'] ?: room_image($room['room_type'])); ?>"
                             alt="<?php echo e($room['room_type']); ?>">
                        <span class="room-type-badge">Room <?php echo e($room['room_number']); ?></span>
                    </div>
                    <div class="card-body">
                        <h3><?php echo e($room['room_type']); ?></h3>
                        <p><?php echo e($room['description']); ?></p>
                        <?php if ($room['amenities']): ?>
                        <div class="amenity-list">
                            <?php foreach (array_slice(explode(',', $room['amenities']), 0, 4) as $a): ?>
                                <span class="amenity-item"><?php echo e(trim($a)); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        <div class="card-footer">
                            <div class="price-tag">
                                <strong><?php echo money($room['price_per_night']); ?></strong>
                                <span>per night · up to <?php echo e($room['max_guests']); ?> guests</span>
                            </div>
                            <a class="button dark" href="book.php?room_id=<?php echo e($room['id']); ?>">Reserve</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
(function () {
    const toggle = document.getElementById('recommendToggle');
    const body   = document.getElementById('recommendBody');
    const btn    = document.getElementById('recommendBtn');

    if (toggle && body) {
        if (body.classList.contains('visible')) {
            toggle.classList.add('open');
            toggle.setAttribute('aria-expanded', 'true');
        }
        toggle.addEventListener('click', () => {
            const open = body.classList.toggle('visible');
            toggle.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    const form = document.getElementById('recommendationForm');
    if (form && btn) {
        form.addEventListener('submit', () => {
            btn.innerHTML = '<span class="spinner"></span>Searching…';
            btn.disabled = true;
        });
    }

    const grid     = document.getElementById('roomGrid');
    const search   = document.getElementById('filterSearch');
    const typeEl   = document.getElementById('filterType');
    const priceEl  = document.getElementById('filterPrice');
    const resetBtn = document.getElementById('filterReset');
    const countEl  = document.getElementById('roomCount');

    if (!grid) return;
    const cards = Array.from(grid.querySelectorAll('.card'));

    function applyFilters() {
        const q    = (search.value || '').toLowerCase().trim();
        const type = (typeEl.value || '').toLowerCase();
        const dir  = priceEl.value;

        let visible = cards.filter(card => {
            return (!q || card.dataset.search.includes(q)) &&
                   (!type || card.dataset.type === type);
        });

        visible.sort((a, b) => {
            const diff = parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            return dir === 'desc' ? -diff : diff;
        });

        cards.forEach(c => { c.style.display = 'none'; });
        visible.forEach((c, i) => {
            c.style.display = '';
            c.style.animationDelay = (i * 0.06) + 's';
        });

        if (countEl) countEl.textContent = visible.length;
    }

    search.addEventListener('input', applyFilters);
    typeEl.addEventListener('change', applyFilters);
    priceEl.addEventListener('change', applyFilters);
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            search.value = ''; typeEl.value = ''; priceEl.value = 'asc';
            applyFilters();
        });
    }
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
