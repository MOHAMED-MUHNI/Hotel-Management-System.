<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('rooms.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '') $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

    $exists = pdo()->prepare('SELECT COUNT(*) FROM users WHERE email = :email');
    $exists->execute(['email' => $email]);
    if ((int) $exists->fetchColumn() > 0) {
        $errors[] = 'An account with this email already exists.';
    }

    if (!$errors) {
        $statement = pdo()->prepare('INSERT INTO users (name, email, phone, password_hash, role, status) VALUES (:name, :email, :phone, :password_hash, "user", "active")');
        $statement->execute([
            'name'          => $name,
            'email'         => $email,
            'phone'         => $phone,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        flash_set('success', 'Account created! Sign in to start booking. ✨');
        redirect('login.php');
    }
}

$pageTitle = 'Create Account | Grand Vista Hotel';
require __DIR__ . '/includes/header.php';
?>

<div style="min-height:calc(100vh - 68px);display:grid;grid-template-columns:1fr 1fr;">

    <!-- Left: image panel (desktop only) -->
    <div style="position:relative;overflow:hidden;display:none;background:linear-gradient(160deg,#1e3a8a 0%,#2563eb 60%,#7c3aed 100%);" class="auth-img-panel">
        <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=1200&q=85"
             alt="Hotel room"
             style="width:100%;height:100%;object-fit:cover;mix-blend-mode:overlay;opacity:0.35;">
        <div style="position:absolute;inset:0;padding:56px;display:flex;flex-direction:column;justify-content:flex-end;">
            <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:8px;">
                <?php foreach ([
                    ['✓', 'Free account, cancel anytime'],
                    ['✓', 'AI-powered room recommendations'],
                    ['✓', 'Booking history & management'],
                    ['✓', '24/7 AI concierge access'],
                ] as [$icon, $text]): ?>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:22px;height:22px;background:rgba(255,255,255,0.15);border-radius:50%;display:grid;place-items:center;font-size:0.75rem;color:#fff;font-weight:700;flex-shrink:0;"><?php echo $icon; ?></div>
                        <span style="font-size:0.9rem;color:rgba(255,255,255,0.8);font-weight:500;"><?php echo $text; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Right: form -->
    <div style="display:flex;align-items:center;justify-content:center;padding:48px 32px;background:var(--bg);min-height:calc(100vh - 68px);">
        <div style="width:100%;max-width:440px;">

            <div style="margin-bottom:var(--sp-10);">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:12px;display:grid;place-items:center;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;color:#fff;font-size:1rem;margin-bottom:var(--sp-6);box-shadow:var(--shadow-blue);">GV</div>
                <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.9rem;font-weight:800;letter-spacing:-0.03em;color:var(--text);margin-bottom:8px;line-height:1.1;">Create your account</h1>
                <p style="font-size:0.9rem;color:var(--muted);line-height:1.6;">Join thousands of guests enjoying smarter hotel stays.</p>
            </div>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $err): ?>
                        <div><?php echo e($err); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" style="gap:var(--sp-4);">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="name">Full name</label>
                    <input type="text" id="name" name="name" placeholder="Your full name"
                           value="<?php echo e($_POST['name'] ?? ''); ?>" required autocomplete="name">
                </div>
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                           value="<?php echo e($_POST['email'] ?? ''); ?>" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="phone">Phone number <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                    <input type="text" id="phone" name="phone" placeholder="+91 98765 43210"
                           value="<?php echo e($_POST['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Min. 6 characters" required autocomplete="new-password">
                </div>
                <button class="button primary" type="submit" style="width:100%;justify-content:center;padding:14px;font-size:0.9rem;margin-top:4px;">
                    Create Free Account →
                </button>
                <p style="font-size:0.75rem;color:var(--muted);text-align:center;line-height:1.5;">By creating an account you agree to our terms of service and privacy policy.</p>
            </form>

            <div style="margin-top:var(--sp-8);padding-top:var(--sp-6);border-top:1px solid var(--border);text-align:center;">
                <p style="font-size:0.875rem;color:var(--muted);">
                    Already have an account?
                    <a href="login.php" style="color:var(--primary);font-weight:600;text-decoration:underline;text-underline-offset:3px;">Sign in</a>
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
