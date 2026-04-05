<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['new_status'])) {
    $stmt = pdo()->prepare('UPDATE users SET status = :status WHERE id = :id');
    $stmt->execute(['status' => $_POST['new_status'], 'id' => (int) $_POST['user_id']]);
    flash_set('success', 'User status updated.');
    redirect('users.php');
}

$pageTitle = 'Manage Users | Grand Vista Hotel';
$users     = pdo()->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="admin-page">

    <div class="admin-title-bar">
        <div class="admin-inner">
            <p class="admin-eyebrow">Administration</p>
            <h1 class="admin-heading">Users</h1>
            <p class="admin-subheading">Block or reactivate registered guests.</p>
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
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td style="font-weight:500;"><?php echo e($user['name']); ?></td>
                                <td style="color:var(--muted);"><?php echo e($user['email']); ?></td>
                                <td><?php echo ucfirst($user['role']); ?></td>
                                <td><span class="status-badge <?php echo $user['status'] === 'active' ? 'status-confirmed' : 'status-cancelled'; ?>"><?php echo ucfirst($user['status']); ?></span></td>
                                <td>
                                    <?php if ($user['role'] !== 'admin'): ?>
                                        <form method="post" class="admin-inline-form">
                                            <input type="hidden" name="user_id" value="<?php echo e($user['id']); ?>">
                                            <select name="new_status" class="admin-select">
                                                <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                <option value="blocked" <?php echo $user['status'] === 'blocked' ? 'selected' : ''; ?>>Blocked</option>
                                            </select>
                                            <button class="button primary" type="submit" style="padding:10px 16px;font-size:0.72rem;">Update</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="status-badge status-confirmed">System Admin</span>
                                    <?php endif; ?>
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
