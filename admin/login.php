<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if (is_logged_in() && is_admin()) {
    redirect('dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $statement = pdo()->prepare('SELECT * FROM users WHERE email = :email AND role = "admin" LIMIT 1');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $errors[] = 'Invalid admin credentials.';
    } elseif ($user['status'] !== 'active') {
        $errors[] = 'This admin account is blocked.';
    } else {
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        redirect('dashboard.php');
    }
}

$pageTitle = 'Admin Login | ' . app_config('app_name');
require __DIR__ . '/../includes/header.php';
?>

<section class="auth-layout">
    <div class="auth-card">
        <h2>Admin Login</h2>
        <p class="muted">Use the admin credentials to manage rooms, bookings, and users.</p>
        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?php echo e($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <input type="email" name="email" placeholder="Admin email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button class="button primary" type="submit">Login as admin</button>
        </form>
    </div>
    <div class="auth-card">
        <h2>Default account</h2>
        <p>Email: admin@hotel.local</p>
        <p>Password: Admin@1234</p>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
