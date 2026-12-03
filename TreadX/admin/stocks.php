<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_admin();

$db = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symbol = strtoupper(trim($_POST['symbol'] ?? ''));
    $price = (float)($_POST['base_price'] ?? 0);
    $change = (float)($_POST['change_pct'] ?? 0);

    if ($symbol !== '' && $price > 0) {
        $st = $db->prepare("UPDATE stocks SET base_price=?,change_pct=? WHERE symbol=?");
        $st->execute([$price,$change,$symbol]);
    }
    header('Location: stocks.php');
    exit;
}

$rows = stocks();
?>
<!doctype html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Stocks - TreadX Admin</title><link rel="stylesheet" href="/projects/TreadX/assets/css/app.css?v=5">
</head><body>
<header class="topbar"><a class="brand" href="index.php">Tread<span>X</span> Admin</a><div class="top-user"><a href="logout.php">Logout</a></div></header>
<main class="container">
<h1>Stocks</h1><p class="muted">Manage values used by the TreadX virtual market.</p>
<section class="panel"><div class="table-wrap"><table class="table">
<tr><th>Symbol</th><th>Name</th><th>Exchange</th><th>Base Price</th><th>Change %</th><th>TV Symbol</th><th>Save</th></tr>
<?php foreach($rows as $s): ?><tr><form method="post">
<td><strong><?=h($s['symbol'])?></strong><input type="hidden" name="symbol" value="<?=h($s['symbol'])?>"></td>
<td><?=h($s['name'])?></td><td><?=h($s['exchange'])?></td>
<td><input class="input" style="max-width:130px" type="number" step="0.01" name="base_price" value="<?=h($s['base_price'])?>"></td>
<td><input class="input" style="max-width:100px" type="number" step="0.01" name="change_pct" value="<?=h($s['change_pct'])?>"></td>
<td><?=h($s['tv_symbol'])?></td><td><button class="btn small">Save</button></td>
</form></tr><?php endforeach; ?>
</table></div></section>
</main></body></html>