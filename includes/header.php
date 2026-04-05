<?php

$pageTitle   = $pageTitle ?? app_config('app_name');
$currentUser = current_user();
$isAdmin     = ($currentUser['role'] ?? '') === 'admin';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="StayEase — discover and book premium hotel rooms. AI-powered concierge, instant confirmation, best rates.">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(site_path('assets/css/style.css')); ?>">
</head>
<body>
<div class="page-shell">

    <!-- ── NAVBAR ── -->
    <header class="topbar" id="topbar">
        <a class="brand" href="<?php echo e(site_path('index.php')); ?>">
            <div class="brand-mark">GV</div>
            <div class="brand-text">
                <strong>Grand Vista</strong>
                <small>Hotel &amp; Residences</small>
            </div>
        </a>

        <!-- Desktop nav -->
        <nav class="nav" id="mainNav">
            <a href="<?php echo e(site_path('rooms.php')); ?>">Rooms</a>
            <?php if ($currentUser): ?>
                <a href="<?php echo e(site_path('history.php')); ?>">My Bookings</a>
                <?php if ($isAdmin): ?>
                    <span class="nav-divider"></span>
                    <a href="<?php echo e(site_path('admin/dashboard.php')); ?>">Admin</a>
                <?php endif; ?>
                <span class="nav-divider"></span>
                <a href="<?php echo e(site_path('logout.php')); ?>">Logout</a>
            <?php else: ?>
                <a href="<?php echo e(site_path('login.php')); ?>">Sign In</a>
                <span class="nav-divider"></span>
                <a class="nav-cta" href="<?php echo e(site_path('register.php')); ?>">Get Started</a>
            <?php endif; ?>
        </nav>

        <!-- Hamburger (mobile only) -->
        <button class="hamburger" id="hamburger" aria-label="Toggle navigation" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </header>

    <!-- Mobile nav overlay -->
    <nav class="nav-mobile" id="navMobile" role="navigation" aria-label="Mobile navigation">
        <a href="<?php echo e(site_path('rooms.php')); ?>">🛏 Rooms</a>
        <?php if ($currentUser): ?>
            <a href="<?php echo e(site_path('history.php')); ?>">📋 My Bookings</a>
            <?php if ($isAdmin): ?>
                <a href="<?php echo e(site_path('admin/dashboard.php')); ?>">⚙️ Admin Panel</a>
            <?php endif; ?>
            <a href="<?php echo e(site_path('logout.php')); ?>">🚪 Logout</a>
        <?php else: ?>
            <a href="<?php echo e(site_path('login.php')); ?>">🔑 Sign In</a>
            <a class="nav-cta" href="<?php echo e(site_path('register.php')); ?>">✨ Get Started — Free</a>
        <?php endif; ?>
    </nav>

    <main class="main-content">
        <?php if ($flash = flash_get()): ?>
            <div style="max-width:1200px;margin:16px auto 0;padding:0 24px;">
                <div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div>
            </div>
        <?php endif; ?>
