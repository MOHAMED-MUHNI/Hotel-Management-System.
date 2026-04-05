<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$pageTitle = 'My Bookings | Grand Vista Hotel';
$statement = pdo()->prepare('SELECT b.*, r.room_number, r.room_type, r.image_url, r.price_per_night FROM bookings b INNER JOIN rooms r ON r.id = b.room_id WHERE b.user_id = :user_id ORDER BY b.created_at DESC');
$statement->execute(['user_id' => current_user()['id']]);
$bookings = $statement->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<!-- Title bar -->
<div style="background:var(--forest);padding:64px 0 40px;">
    <div class="section-inner">
        <span class="section-label" style="color:var(--gold-light);">Member Area</span>
        <h1 class="section-title" style="color:var(--cream);margin-bottom:8px;">My <em>Bookings</em></h1>
        <p class="lead" style="color:rgba(245,240,232,0.5);max-width:480px;">View and track all your reservations at Grand Vista.</p>
    </div>
</div>

<section class="section">
    <div class="section-inner">

        <?php if (!$bookings): ?>
            <div class="notice" style="text-align:center;padding:48px;">
                <p style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:300;color:var(--muted);margin-bottom:16px;">No reservations yet</p>
                <a class="button primary" href="rooms.php">Browse our rooms</a>
            </div>
        <?php else: ?>
            <div class="admin-card">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Room</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Guests</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td>
                                        <strong style="display:block;font-weight:500;"><?php echo e($booking['room_type']); ?></strong>
                                        <span style="font-size:0.78rem;color:var(--muted);">Room <?php echo e($booking['room_number']); ?></span>
                                    </td>
                                    <td><?php echo e($booking['check_in']); ?></td>
                                    <td><?php echo e($booking['check_out']); ?></td>
                                    <td><?php echo e($booking['guests']); ?></td>
                                    <td style="font-weight:500;"><?php echo money($booking['total_amount']); ?></td>
                                    <td><span class="status-badge status-<?php echo e($booking['status']); ?>"><?php echo e(ucfirst($booking['status'])); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
