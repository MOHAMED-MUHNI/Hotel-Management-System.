<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('rooms.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $statement = pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $errors[] = 'Invalid email or password.';
    } elseif ($user['status'] !== 'active') {
        $errors[] = 'Your account has been suspended. Contact support.';
    } else {
        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
        flash_set('success', 'Welcome back, ' . $user['name'] . '! 👋');
        redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'rooms.php');
    }
}

$pageTitle = 'Sign In | Grand Vista Hotel';
require __DIR__ . '/includes/header.php';
?>

<div style="min-height:calc(100vh - 68px);display:grid;grid-template-columns:1fr 1fr;">

    <!-- Left: image panel -->
    <div style="position:relative;overflow:hidden;display:none;background:linear-gradient(160deg,#1e3a8a 0%,#2563eb 60%,#7c3aed 100%);" class="auth-img-panel">
        <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1200&q=85"
             alt="Hotel lobby"
             style="width:100%;height:100%;object-fit:cover;mix-blend-mode:overlay;opacity:0.4;">
        <div style="position:absolute;inset:0;padding:56px;display:flex;flex-direction:column;justify-content:flex-end;">
            <blockquote style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.75rem;font-weight:700;color:#fff;line-height:1.2;letter-spacing:-0.03em;margin-bottom:16px;">"Every great journey starts with the right place to stay."</blockquote>
            <p style="font-size:0.82rem;color:rgba(255,255,255,0.5);font-weight:500;">Grand Vista Hotel · Est. 2024</p>
        </div>
    </div>

    <!-- Right: form -->
    <div style="display:flex;align-items:center;justify-content:center;padding:48px 32px;background:var(--bg);min-height:calc(100vh - 68px);">
        <div style="width:100%;max-width:420px;">

            <!-- Logo mark on mobile -->
            <div style="margin-bottom:var(--sp-10);">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:12px;display:grid;place-items:center;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;color:#fff;font-size:1rem;margin-bottom:var(--sp-6);box-shadow:var(--shadow-blue);">GV</div>
                <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.9rem;font-weight:800;letter-spacing:-0.03em;color:var(--text);margin-bottom:8px;line-height:1.1;">Welcome back</h1>
                <p style="font-size:0.9rem;color:var(--muted);line-height:1.6;">Sign in to access your bookings and member benefits.</p>
            </div>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $e): ?>
                        <div><?php echo e($e); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" style="gap:var(--sp-5);">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                           value="<?php echo e($_POST['email'] ?? ''); ?>" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                </div>
                <button class="button primary" type="submit" style="width:100%;justify-content:center;padding:14px;font-size:0.9rem;margin-top:4px;">
                    Sign in to your account →
                </button>
            </form>

            <div style="margin-top:var(--sp-8);padding-top:var(--sp-6);border-top:1px solid var(--border);text-align:center;">
                <p style="font-size:0.875rem;color:var(--muted);">
                    New to Grand Vista?
                    <a href="register.php" style="color:var(--primary);font-weight:600;text-decoration:underline;text-underline-offset:3px;">Create a free account</a>
                </p>
            </div>

        </div>
    </div>
</div>

<style>
@media (min-width: 769px) {
    .auth-img-panel { display: block !important; }
}
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>
