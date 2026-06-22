<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'reens_foodie_hub');

define('APP_ROOT', dirname(__DIR__));
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (Throwable $e) {
    die('<div style="font-family:Arial;padding:30px;max-width:760px;margin:auto"><h2>Database connection failed</h2><p>Start Apache/MySQL in XAMPP and import <strong>database/reens_foodie_hub.sql</strong> in phpMyAdmin.</p><pre>' . htmlspecialchars($e->getMessage()) . '</pre></div>');
}

function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): void { header('Location: ' . $path); exit; }
function money($amount): string { return 'Ksh ' . number_format((float)$amount, 0); }
function user(): ?array { return $_SESSION['user'] ?? null; }
function is_customer(): bool { $u = user(); return $u && $u['role'] === 'customer'; }
function has_role(array $roles): bool { $u = user(); return $u && in_array($u['role'], $roles, true); }
function require_login(): void { if (!user()) { flash('warning','Please login first.'); redirect('login.php'); } }
function require_admin(): void { require_login(); if (!has_role(['admin','manager','cashier','kitchen','delivery'])) { flash('error','You are not allowed to open the staff dashboard.'); redirect('index.php'); } }
function flash(string $type, string $message): void { $_SESSION['flash'][] = ['type'=>$type, 'message'=>$message]; }
function flashes(): array { $items = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $items; }
function active(string $file): string { return basename($_SERVER['PHP_SELF']) === $file ? 'active' : ''; }
function asset(string $path): string {
    $path = ltrim($path, '/');
    $file = APP_ROOT . '/' . $path;
    return $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}
function logo_path(): string { return asset('assets/images/logo.png'); }
function img_path(?string $image): string {
    $name = basename((string)($image ?: 'fried-chicken.jpg'));
    if ($name === '' || !preg_match('/^[A-Za-z0-9._-]+$/', $name)) { $name = 'fried-chicken.jpg'; }
    $path = 'assets/images/foods/' . $name;
    if (!is_file(APP_ROOT . '/' . $path)) { $path = 'assets/images/foods/fried-chicken.jpg'; }
    return asset($path);
}
function delivery_fee(float $sub): float { if ($sub <= 0) return 0; return $sub >= 3500 ? 0 : 150; }
function packaging_fee(float $sub): float { return $sub > 0 ? 50 : 0; }
function cart(): array { return $_SESSION['cart'] ?? []; }
function cart_count(): int { $n=0; foreach(cart() as $q) $n += (int)$q; return $n; }
function cart_items(mysqli $conn): array {
    $cart = cart(); if (!$cart) return [];
    $ids = array_map('intval', array_keys($cart)); $in = implode(',', $ids); $rows = [];
    if ($in) { $result = $conn->query("SELECT mi.*, c.name category_name FROM menu_items mi LEFT JOIN categories c ON c.id=mi.category_id WHERE mi.id IN ($in)");
        while ($item = $result->fetch_assoc()) { $qty = max(1, (int)($cart[$item['id']] ?? 1)); $item['quantity']=$qty; $item['subtotal']=$qty*(float)$item['price']; $rows[]=$item; }
    }
    return $rows;
}
function cart_subtotal(mysqli $conn): float { $s=0; foreach(cart_items($conn) as $i) $s += (float)$i['subtotal']; return $s; }
function cart_total(mysqli $conn): float { $sub=cart_subtotal($conn); return $sub + delivery_fee($sub) + packaging_fee($sub); }
function next_code(mysqli $conn, string $table, string $field, string $prefix): string {
    $sql = "SELECT `$field` FROM `$table` WHERE `$field` LIKE CONCAT(?, '%') ORDER BY id DESC LIMIT 1";
    $stmt = $conn->prepare($sql); $stmt->bind_param('s', $prefix); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
    if (!$row || empty($row[$field])) return $prefix . '001';
    $num = (int)preg_replace('/\D+/', '', $row[$field]); return $prefix . str_pad((string)($num + 1), 3, '0', STR_PAD_LEFT);
}
function order_steps(): array { return ['pending'=>'Pending','paid'=>'Paid','preparing'=>'Preparing','out_for_delivery'=>'Out for Delivery','delivered'=>'Delivered']; }
function step_index(string $status): int { $keys=array_keys(order_steps()); $i=array_search($status,$keys,true); return $i===false?0:$i; }
function status_label(string $status): string { return order_steps()[$status] ?? ucwords(str_replace('_',' ',$status)); }
function status_class(string $status): string { return strtolower(str_replace('_','-',$status)); }
?>
