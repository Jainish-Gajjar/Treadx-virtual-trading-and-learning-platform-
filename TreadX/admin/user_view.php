<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$db = db();

$st = $db->prepare("SELECT id,name,email,balance,created_at FROM users WHERE id=? LIMIT 1");
$st->execute([$id]);
$u = $st->fetch();

if (!$u) {
    header('Location: users.php');
    exit;
}

$st = $db->prepare("SELECT symbol,qty,avg_price FROM holdings WHERE user_id=? AND qty>0 ORDER BY symbol");
$st->execute([$id]);
$holdings = $st->fetchAll();

$st = $db->prepare("SELECT symbol,side,qty,price,total,order_type,status,created_at FROM orders WHERE user_id=? ORDER BY id DESC");
$st->execute([$id]);
$orders = $st->fetchAll();
?>
<!doctype html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>User - TreadX Admin</title><link rel="stylesheet" href="/projects/TreadX/assets/css/app.css?v=5">
</head><body>
<header class="topbar"><a class="brand" href="index.php">Tread<span>X</span> Admin</a><div class="top-user"><a href="users.php">Users</a></div></header>
<main class="container">
<h1><?=h($u['name'])?></h1>
<p class="muted"><?=h($u['email'])?> • Virtual cash: <?=money($u['balance'])?></p>

<section class="panel" style="padding:20px;margin-bottom:20px">
<h2>Holdings</h2><div class="table-wrap"><table class="table">
<tr><th>Symbol</th><th>Quantity</th><th>Average Price</th></tr>
<?php foreach($holdings as $h): ?><tr><td><?=h($h['symbol'])?></td><td><?=h($h['qty'])?></td><td><?=money($h['avg_price'])?></td></tr><?php endforeach; ?>
</table></div></section>

<section class="panel" style="padding:20px">
<h2>Orders</h2><div class="table-wrap"><table class="table">
<tr><th>Symbol</th><th>Side</th><th>Qty</th><th>Price</th><th>Total</th><th>Type</th><th>Status</th></tr>
<?php foreach($orders as $o): ?><tr>
<td><?=h($o['symbol'])?></td><td><?=h($o['side'])?></td><td><?=h($o['qty'])?></td><td><?=money($o['price'])?></td><td><?=money($o['total'])?></td><td><?=h($o['order_type'])?></td><td><?=h($o['status'])?></td>
</tr><?php endforeach; ?>
</table></div></section>
</main></body></html>