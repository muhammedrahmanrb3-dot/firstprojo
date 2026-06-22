<?php require_once __DIR__ . '/../config/init.php'; require_admin(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($page_title ?? 'Dashboard') ?> - Reens Foodie Hub</title>
    <meta name="theme-color" content="#760b1b">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= h(asset('assets/css/style.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="sidebar">
        <a class="admin-brand" href="dashboard.php"><img src="<?= h(logo_path()) ?>" alt="Reens Foodie Hub logo" width="96" height="96"><span>Reens Admin</span></a>
        <a class="<?= active('dashboard.php') ?>" href="dashboard.php">📊 Dashboard</a>
        <a class="<?= active('customers.php') ?>" href="customers.php">👥 Customers</a>
        <a class="<?= active('menu_admin.php') ?>" href="menu_admin.php">🍽 Menu</a>
        <a class="<?= active('orders_admin.php') ?>" href="orders_admin.php">🧾 Orders</a>
        <a class="<?= active('payments.php') ?>" href="payments.php">💳 Payments</a>
        <a class="<?= active('deliveries.php') ?>" href="deliveries.php">🛵 Deliveries</a>
        <a class="<?= active('reports.php') ?>" href="reports.php">📈 Reports</a>
        <?php if(has_role(['admin','manager'])): ?><a class="<?= active('users.php') ?>" href="users.php">🔐 Users</a><?php endif; ?>
        <a href="index.php">🌐 Website</a><a href="logout.php">↩ Logout</a>
    </aside>
    <section class="admin-main">
        <div class="admin-top"><button onclick="document.body.classList.toggle('show-sidebar')">☰</button><div><h1><?= h($page_title ?? 'Dashboard') ?></h1><p>Welcome, <?= h(user()['full_name'] ?? 'User') ?> · <?= h(ucfirst(user()['role'] ?? '')) ?></p></div></div>
        <?php foreach(flashes() as $f): ?><div class="flash <?= h($f['type']) ?>"><?= h($f['message']) ?></div><?php endforeach; ?>
