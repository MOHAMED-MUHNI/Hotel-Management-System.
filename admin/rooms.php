<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_room_id'])) {
    $stmt = pdo()->prepare('DELETE FROM rooms WHERE id = :id');
    $stmt->execute(['id' => (int) $_POST['delete_room_id']]);
    flash_set('success', 'Room deleted successfully.');
    redirect('rooms.php');
}

$pageTitle = 'Manage Rooms | Grand Vista Hotel';
$rooms     = pdo()->query('SELECT * FROM rooms ORDER BY created_at DESC')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="admin-page">

    <div class="admin-title-bar">
        <div class="admin-inner" style="display:flex;align-items:flex-end;justify-content:space-between;gap:20px;flex-wrap:wrap;">
            <div>
                <p class="admin-eyebrow">Administration</p>
                <h1 class="admin-heading">Rooms</h1>
                <p class="admin-subheading">Add, edit, or remove room listings.</p>
            </div>
            <a class="button primary" href="room-form.php" style="margin-bottom:6px;">+ Add New Room</a>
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
                            <th>Room #</th>
                            <th>Type</th>
                            <th>Price / Night</th>
                            <th>Max Guests</th>
                            <th>Available</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rooms as $room): ?>
                            <tr>
                                <td style="font-weight:500;"><?php echo e($room['room_number']); ?></td>
                                <td><?php echo e($room['room_type']); ?></td>
                                <td style="font-weight:500;"><?php echo money($room['price_per_night']); ?></td>
                                <td><?php echo e($room['max_guests']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $room['is_available'] ? 'status-confirmed' : 'status-cancelled'; ?>">
                                        <?php echo $room['is_available'] ? 'Yes' : 'No'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:8px;">
                                        <a class="button dark" href="room-form.php?id=<?php echo e($room['id']); ?>" style="padding:8px 14px;font-size:0.72rem;">Edit</a>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="delete_room_id" value="<?php echo e($room['id']); ?>">
                                            <button class="button danger" type="submit" onclick="return confirm('Delete this room?');" style="padding:8px 14px;font-size:0.72rem;">Delete</button>
                                        </form>
                                    </div>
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
