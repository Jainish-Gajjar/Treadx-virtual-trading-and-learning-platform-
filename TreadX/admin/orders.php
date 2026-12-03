<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_admin();

$rows = db()->query("SELECT o.id,o.symbol,o.side,o.qty,o.price,o.total,o.order_type,o.status,o.created_at,u.name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC")->fetchAll();
?>
<!doctype html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Orders - TreadX Admin</title><link rel="stylesheet" href="/projects/TreadX/assets/css/app.css?v=5">
</head><body>
<header class="topbar"><a class="brand" href="index.php">Tread<span>X</span> Admin</a><div class="top-user"><a href="logout.php">Logout</a></div></header>
<main class="container">
<h1>Virtual Orders</h1><p class="muted">All learner practice orders.</p>
<section class="panel"><div class="table-wrap"><table class="table">
<tr><th>User</th><th>Symbol</th><th>Side</th><th>Qty</th><th>Price</th><th>Total</th><th>Type</th><th>Status</th><th>Date</th></tr>
<?php foreach($rows as $r): ?><tr>
<td><?=h($r['name'])?></td><td><?=h($r['symbol'])?></td><td><?=h($r['side'])?></td><td><?=h($r['qty'])?></td><td><?=money($r['price'])?></td><td><?=money($r['total'])?></td><td><?=h($r['order_type'])?></td><td><?=h($r['status'])?></td><td><?=h($r['created_at'])?></td>
</tr><?php endforeach; ?>
</table></div></section>
</main></body></html>