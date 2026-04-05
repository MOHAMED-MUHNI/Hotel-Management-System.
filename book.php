<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$roomId    = (int) ($_GET['room_id'] ?? $_POST['room_id'] ?? 0);
$statement = pdo()->prepare('SELECT * FROM rooms WHERE id = :id LIMIT 1');
$statement->execute(['id' => $roomId]);
$room = $statement->fetch();

if (!$room) {
    flash_set('error', 'Room not found.');
    redirect('rooms.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $checkIn  = $_POST['check_in'] ?? '';
    $checkOut = $_POST['check_out'] ?? '';
    $guests   = (int) ($_POST['guests'] ?? 1);
    $notes    = trim($_POST['notes'] ?? '');

    if ($checkIn === '' || $checkOut === '') {
        $errors[] = 'Check-in and check-out dates are required.';
    } elseif ($checkIn >= $checkOut) {
        $errors[] = 'Check-out date must be after check-in date.';
    }

    if ($guests < 1 || $guests > (int) $room['max_guests']) {
        $errors[] = 'Guest count must be between 1 and ' . $room['max_guests'] . '.';
    }

    if (!room_is_available(pdo(), (int) $room['id'], $checkIn, $checkOut)) {
        $errors[] = 'This room is already booked for the selected dates.';
    }

    if (!$errors) {
        $total     = calculate_booking_total((float) $room['price_per_night'], $checkIn, $checkOut);
        $statement = pdo()->prepare('INSERT INTO bookings (user_id, room_id, check_in, check_out, guests, total_amount, status, notes) VALUES (:user_id, :room_id, :check_in, :check_out, :guests, :total_amount, "pending", :notes)');
        $statement->execute([
            'user_id'      => current_user()['id'],
            'room_id'      => $room['id'],
            'check_in'     => $checkIn,
            'check_out'    => $checkOut,
            'guests'       => $guests,
            'total_amount' => $total,
            'notes'        => $notes,
        ]);
        flash_set('success', 'Your reservation request has been placed.');
        redirect('history.php');
    }
}

$pageTitle = 'Reserve ' . $room['room_type'] . ' | Grand Vista Hotel';
require __DIR__ . '/includes/header.php';
?>

<!-- Title bar -->
<div style="background:var(--forest);padding:64px 0 40px;">
    <div class="section-inner">
        <span class="section-label" style="color:var(--gold-light);">Reservation</span>
        <h1 class="section-title" style="color:var(--cream);margin-bottom:8px;"><em><?php echo e($room['room_type']); ?></em></h1>
        <p class="lead" style="color:rgba(245,240,232,0.5);">Room <?php echo e($room['room_number']); ?> · Up to <?php echo e($room['max_guests']); ?> guests</p>
    </div>
</div>

<section class="section">
    <div class="section-inner">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;">

            <!-- Room detail -->
            <div>
                <div style="border-radius:2px;overflow:hidden;margin-bottom:24px;">
                    <img src="<?php echo e($room['image_url'] ?: room_image($room['room_type'])); ?>"
                         alt="<?php echo e($room['room_type']); ?>"
                         style="width:100%;height:360px;object-fit:cover;">
                </div>
                <h2 style="font-family:'Cormorant Garamond',serif;font-size:1.8rem;font-weight:300;margin-bottom:8px;"><?php echo e($room['room_type']); ?></h2>
                <p style="color:var(--muted);line-height:1.7;margin-bottom:16px;"><?php echo e($room['description']); ?></p>
                <?php if ($room['amenities']): ?>
                    <div class="amenity-list" style="margin-bottom:16px;">
                        <?php foreach (explode(',', $room['amenities']) as $a): ?>
                            <span class="amenity-item"><?php echo e(trim($a)); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div style="padding:20px;background:var(--cream-2);border-radius:2px;border-left:3px solid var(--gold);">
                    <span style="font-size:2rem;font-family:'Cormorant Garamond',serif;font-weight:300;color:var(--forest);"><?php echo money($room['price_per_night']); ?></span>
                    <span style="font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted);margin-left:8px;">per night</span>
                </div>
            </div>

            <!-- Booking form -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="admin-card-title">Make a Reservation</h2>
                </div>
                <div class="admin-card-body">
                    <?php if ($errors): ?>
                        <div class="alert alert-error" style="margin-bottom:20px;">
                            <?php foreach ($errors as $error): ?>
                                <div><?php echo e($error); ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="room_id" value="<?php echo e($room['id']); ?>">
                        <div class="form-group">
                            <label>Check-in date</label>
                            <input type="date" name="check_in" required>
                        </div>
                        <div class="form-group">
                            <label>Check-out date</label>
                            <input type="date" name="check_out" required>
                        </div>
                        <div class="form-group">
                            <label>Number of guests</label>
                            <input type="number" name="guests" min="1" max="<?php echo e($room['max_guests']); ?>" value="1" required>
                        </div>
                        <div class="form-group">
                            <label>Special requests <span style="opacity:0.5;">(optional)</span></label>
                            <textarea name="notes" placeholder="Dietary requirements, room preferences…"></textarea>
                        </div>
                        <button class="button primary" type="submit" style="width:100%;justify-content:center;">Confirm Reservation</button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Reviews section -->
        <div class="admin-card" style="margin-top:40px;" id="reviewsSection" data-room-id="<?php echo e($room['id']); ?>">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Guest Reviews</h2>
            </div>
            <div class="admin-card-body">
                <form id="reviewForm" data-room-id="<?php echo e($room['id']); ?>">
                    <div class="split">
                        <div class="form-group">
                            <label>Your rating</label>
                            <select name="rating" required>
                                <option value="">Select rating</option>
                                <option value="5">5 — Excellent</option>
                                <option value="4">4 — Very Good</option>
                                <option value="3">3 — Good</option>
                                <option value="2">2 — Fair</option>
                                <option value="1">1 — Poor</option>
                            </select>
                        </div>
                        <input type="hidden" name="room_id" value="<?php echo e($room['id']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Your review</label>
                        <textarea name="comment" placeholder="Share your experience (5–500 characters)" required></textarea>
                    </div>
                    <button class="button dark" type="submit">Submit Review</button>
                </form>
                <div id="reviewFeedback" style="display:none;margin-top:12px;"></div>
                <div id="reviewsList" class="grid" data-room-id="<?php echo e($room['id']); ?>" style="margin-top:24px;"></div>
            </div>
        </div>

    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
