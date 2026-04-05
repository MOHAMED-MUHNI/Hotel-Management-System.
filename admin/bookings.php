<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['new_status'])) {
    csrf_verify();
    $stmt = pdo()->prepare('UPDATE bookings SET status = :status WHERE id = :id');
    $stmt->execute(['status' => $_POST['new_status'], 'id' => (int) $_POST['booking_id']]);
    flash_set('success', 'Booking status updated.');
    redirect('bookings.php');
}

$pageTitle = 'Manage Bookings | Grand Vista Hotel';
$bookings  = pdo()->query('SELECT b.*, u.name AS user_name, u.email, r.room_type, r.room_number FROM bookings b INNER JOIN users u ON u.id = b.user_id INNER JOIN rooms r ON r.id = b.room_id ORDER BY b.created_at DESC')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="admin-page">

    <div class="admin-title-bar">
        <div class="admin-inner">
            <p class="admin-eyebrow">Administration</p>
            <h1 class="admin-heading">Bookings</h1>
            <p class="admin-subheading">Review and update reservation status.</p>
        </div>
    </div>

    <div class="admin-inner" style="padding-top:32px;padding-bottom:64px;">

        <div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
            <a class="button ghost" href="dashboard.php">← Back to Dashboard</a>
        </div>

        <div class="admin-card">
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Room</th>
                            <th>Stay</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td>
                                    <strong style="display:block;font-weight:500;"><?php echo e($booking['user_name']); ?></strong>
                                    <span style="font-size:0.78rem;color:var(--muted);"><?php echo e($booking['email']); ?></span>
                                </td>
                                <td><?php echo e($booking['room_type']); ?> <span style="color:var(--muted);">(<?php echo e($booking['room_number']); ?>)</span></td>
                                <td><?php echo e($booking['check_in']); ?> → <?php echo e($booking['check_out']); ?></td>
                                <td style="font-weight:500;"><?php echo money($booking['total_amount']); ?></td>
                                <td><span class="status-badge status-<?php echo e($booking['status']); ?>"><?php echo e(ucfirst($booking['status'])); ?></span></td>
                                <td>
                                    <form method="post" class="admin-inline-form">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="booking_id" value="<?php echo e($booking['id']); ?>">
                                        <select name="new_status" class="admin-select">
                                            <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $s): ?>
                                                <option value="<?php echo e($s); ?>" <?php echo $booking['status'] === $s ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="button primary" type="submit" style="padding:10px 16px;font-size:0.72rem;">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
