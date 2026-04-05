<?php

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle   = 'Grand Vista Hotel — Book Premium Rooms with AI Concierge';
$stats = [
    'rooms'    => (int) pdo()->query('SELECT COUNT(*) FROM rooms WHERE is_available = 1')->fetchColumn(),
    'bookings' => (int) pdo()->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
    'guests'   => (int) pdo()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
];
$featuredRooms = pdo()->query('SELECT * FROM rooms WHERE is_available = 1 ORDER BY price_per_night DESC LIMIT 3')->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<!-- ══════════════ HERO ══════════════ -->
<section class="hero">
    <div class="hero-image-side">
        <img class="hero-bg-img"
             src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&q=85"
             alt="Grand Vista luxury suite interior">
    </div>
    <div class="hero-content-side">
        <span class="hero-eyebrow">Trusted by <?php echo e($stats['guests']); ?>+ guests worldwide</span>
        <h1>Find your<br>perfect <em>stay</em></h1>
        <p class="hero-lead">Discover handpicked rooms with AI-powered recommendations. Book in seconds, arrive in comfort.</p>
        <div class="hero-actions">
            <a class="button primary" href="rooms.php">Browse Rooms</a>
            <a class="button outline" href="register.php">Join Free</a>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <strong><?php echo e($stats['rooms']); ?></strong>
                <span>Room types</span>
            </div>
            <div class="stat">
                <strong><?php echo e($stats['bookings']); ?></strong>
                <span>Bookings made</span>
            </div>
            <div class="stat">
                <strong><?php echo e($stats['guests']); ?></strong>
                <span>Happy guests</span>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ FEATURED ROOMS ══════════════ -->
<section class="section">
    <div class="section-inner">
        <div class="section-header">
            <div>
                <span class="section-label">Featured Collection</span>
                <h2 class="section-title">Top-rated <em>rooms</em> &amp; suites</h2>
                <p class="section-subtitle">Thoughtfully designed spaces for every kind of traveller — from solo explorers to families.</p>
            </div>
            <a class="button ghost" href="rooms.php">View all →</a>
        </div>

        <div class="grid rooms">
            <?php foreach ($featuredRooms as $room): ?>
                <article class="card">
                    <div class="room-image-wrap">
                        <img class="room-image"
                             src="<?php echo e($room['image_url'] ?: room_image($room['room_type'])); ?>"
                             alt="<?php echo e($room['room_type']); ?>">
                        <span class="room-type-badge"><?php echo e($room['room_type']); ?></span>
                        <span class="avail-badge">Available</span>
                    </div>
                    <div class="card-body">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                            <h3><?php echo e($room['room_type']); ?></h3>
                            <span style="font-size:0.72rem;color:var(--muted);font-weight:500;">Room <?php echo e($room['room_number']); ?></span>
                        </div>
                        <p><?php echo e($room['description']); ?></p>
                        <?php if ($room['amenities']): ?>
                        <div class="amenity-list">
                            <?php foreach (array_slice(explode(',', $room['amenities']), 0, 3) as $a): ?>
                                <span class="amenity-item"><?php echo e(trim($a)); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        <div class="card-footer">
                            <div class="price-tag">
                                <strong><?php echo money($room['price_per_night']); ?></strong>
                                <span>/ night · max <?php echo e($room['max_guests']); ?> guests</span>
                            </div>
                            <a class="button primary" style="padding:9px 18px;font-size:0.8rem;" href="book.php?room_id=<?php echo e($room['id']); ?>">Book Now</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════ WHY US ══════════════ -->
<section class="section section-forest">
    <div class="section-inner">
        <div style="text-align:center;margin-bottom:var(--sp-12);">
            <span class="section-label">Why Grand Vista</span>
            <h2 class="section-title">Built for the<br>modern traveller</h2>
        </div>
        <div class="grid three">
            <div class="feature-card animate-on-scroll">
                <div class="feature-number">01</div>
                <h3>Instant booking</h3>
                <p>Reserve any room in under 60 seconds. No phone calls, no waiting — just pick, confirm, and go.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-number">02</div>
                <h3>Gemini AI Concierge</h3>
                <p>Our AI assistant helps you pick the perfect room, answers questions 24/7, and makes every stay smoother.</p>
            </div>
            <div class="feature-card animate-on-scroll">
                <div class="feature-number">03</div>
                <h3>Smart recommendations</h3>
                <p>Input your budget and guest count — our algorithm scores every room and surfaces your best match instantly.</p>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════ TRUST BAR ══════════════ -->
<section class="section section-alt" style="padding:var(--sp-16) 0;">
    <div class="section-inner" style="text-align:center;">
        <p style="font-size:0.75rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:var(--sp-8);">Trusted by guests from across India</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:var(--sp-8);">
            <div class="animate-on-scroll" style="padding:var(--sp-6);background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--shadow-sm);">
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:2rem;font-weight:800;color:var(--primary);letter-spacing:-0.04em;">4.9★</div>
                <div style="font-size:0.8rem;color:var(--muted);margin-top:4px;font-weight:500;">Average rating</div>
            </div>
            <div class="animate-on-scroll" style="padding:var(--sp-6);background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--shadow-sm);">
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:2rem;font-weight:800;color:var(--primary);letter-spacing:-0.04em;">24/7</div>
                <div style="font-size:0.8rem;color:var(--muted);margin-top:4px;font-weight:500;">AI support</div>
            </div>
            <div class="animate-on-scroll" style="padding:var(--sp-6);background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--shadow-sm);">
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:2rem;font-weight:800;color:var(--primary);letter-spacing:-0.04em;">100%</div>
                <div style="font-size:0.8rem;color:var(--muted);margin-top:4px;font-weight:500;">Secure payments</div>
            </div>
            <div class="animate-on-scroll" style="padding:var(--sp-6);background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--shadow-sm);">
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:2rem;font-weight:800;color:var(--primary);letter-spacing:-0.04em;">&lt;60s</div>
                <div style="font-size:0.8rem;color:var(--muted);margin-top:4px;font-weight:500;">Booking time</div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
