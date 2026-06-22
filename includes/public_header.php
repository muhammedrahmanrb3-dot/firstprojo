<?php require_once __DIR__ . '/../config/init.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($page_title ?? 'Reens Foodie Hub') ?></title>
    <meta name="description" content="Reens Foodie Hub restaurant ordering and management system.">
    <meta name="theme-color" content="#760b1b">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= h(asset('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="top-strip"></div>
    <nav class="nav container">
        <a class="brand" href="index.php"><img src="<?= h(logo_path()) ?>" alt="Reens Foodie Hub logo" width="120" height="120"><span>Reens Foodie Hub</span></a>
        <button class="menu-toggle" type="button" aria-label="Open menu" onclick="toggleNav()">☰</button>
        <div class="nav-links" id="navLinks">
            <a class="<?= active('index.php') ?>" href="index.php">Home</a>
            <a class="<?= active('menu_public.php') ?>" href="menu_public.php">Menu</a>
            <a href="menu_public.php?featured=1">Offers</a>
            <a class="<?= active('track.php') ?>" href="track.php">Orders</a>
            <?php if(user()): ?>
                <?php if(!is_customer()): ?><a href="dashboard.php">Dashboard</a><?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a class="nav-button" href="login.php">Login / Register</a>
            <?php endif; ?>
            <a class="cart-link" href="cart.php">🛒 Cart <b><?= cart_count() ?></b></a>
        </div>
    </nav>
</header>
<?php foreach(flashes() as $f): ?><div class="flash <?= h($f['type']) ?> container"><?= h($f['message']) ?></div><?php endforeach; ?>
<main>
