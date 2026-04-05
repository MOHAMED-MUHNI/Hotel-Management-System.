<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$pageTitle   = 'Admin Dashboard | Grand Vista Hotel';
$counts = [
    'rooms'    => (int) pdo()->query('SELECT COUNT(*) FROM rooms')->fetchColumn(),
    'users'    => (int) pdo()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'bookings' => (int) pdo()->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
    'pending'  => (int) pdo()->query('SELECT COUNT(*) FROM bookings WHERE status = "pending"')->fetchColumn(),
];
$recentBookings = pdo()->query('SELECT b.*, u.name AS user_name, r.room_type FROM bookings b INNER JOIN users u ON u.id = b.user_id INNER JOIN rooms r ON r.id = b.room_id ORDER BY b.created_at DESC LIMIT 5')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="admin-page">

    <!-- Page title bar -->
    <div class="admin-title-bar">
        <div class="admin-inner">
            <p class="admin-eyebrow">Administration</p>
            <h1 class="admin-heading">Dashboard</h1>
        </div>
    </div>

    <div class="admin-inner" style="padding-top:32px;padding-bottom:64px;">

        <!-- Stats row -->
        <div class="admin-stats">
            <div class="admin-stat">
                <span class="admin-stat-number"><?php echo e($counts['rooms']); ?></span>
                <span class="admin-stat-label">Total rooms</span>
            </div>
            <div class="admin-stat">
                <span class="admin-stat-number"><?php echo e($counts['users']); ?></span>
                <span class="admin-stat-label">Registered users</span>
            </div>
            <div class="admin-stat">
                <span class="admin-stat-number"><?php echo e($counts['bookings']); ?></span>
                <span class="admin-stat-label">Total bookings</span>
            </div>
            <div class="admin-stat admin-stat-accent">
                <span class="admin-stat-number"><?php echo e($counts['pending']); ?></span>
                <span class="admin-stat-label">Pending review</span>
            </div>
        </div>

        <!-- Quick actions -->
        <div class="admin-card" style="margin-top:24px;">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Quick Actions</h2>
            </div>
            <div class="admin-card-body">
                <div class="admin-actions">
                    <a class="button primary" href="rooms.php">Manage Rooms</a>
                    <a class="button dark" href="bookings.php">View Bookings</a>
                    <a class="button dark" href="users.php">Manage Users</a>
                    <a class="button ghost" href="../logout.php">Logout</a>
                </div>
            </div>
        </div>

        <!-- Recent bookings -->
        <div class="admin-card" style="margin-top:24px;">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Recent Bookings</h2>
                <a class="button ghost" style="font-size:0.72rem;padding:8px 16px;" href="bookings.php">View all</a>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Room</th>
                            <th>Stay</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$recentBookings): ?>
                            <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:32px;">No bookings yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($recentBookings as $booking): ?>
                            <tr>
                                <td><?php echo e($booking['user_name']); ?></td>
                                <td><?php echo e($booking['room_type']); ?></td>
                                <td><?php echo e($booking['check_in']); ?> → <?php echo e($booking['check_out']); ?></td>
                                <td><span class="status-badge status-<?php echo e($booking['status']); ?>"><?php echo e(ucfirst($booking['status'])); ?></span></td>
                                <td><?php echo money($booking['total_amount']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
