<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_admin();

$rows = db()->query('SELECT id,name,balance FROM users ORDER BY balance DESC LIMIT 50')->fetchAll();
foreach ($rows as &$r) {
    $r['portfolio'] = portfolio_value($r['id']);
    $r['total'] = (float)$r['balance'] + (float)$r['portfolio'];
}
unset($r);
usort($rows, function($a,$b){ return $b['total'] <=> $a['total']; });
$rows = array_slice($rows,0,10);
?>
<!doctype html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Leaderboard - TreadX Admin</title><link rel="stylesheet" href="/projects/TreadX/assets/css/app.css?v=5">
</head><body>
<header class="topbar"><a class="brand" href="index.php">Tread<span>X</span> Admin</a><div class="top-user"><a href="logout.php">Logout</a></div></header>
<main class="container">
<h1>Leaderboard</h1><p class="muted">Top virtual portfolio values.</p>
<section class="panel"><div class="table-wrap"><table class="table">
<tr><th>Rank</th><th>Learner</th><th>Virtual Cash</th><th>Holdings</th><th>Total Virtual Value</th></tr>
<?php foreach($rows as $i=>$r): ?><tr>
<td>#<?=($i+1)?></td><td><?=h($r['name'])?></td><td><?=money($r['balance'])?></td><td><?=money($r['portfolio'])?></td><td><strong><?=money($r['total'])?></strong></td>
</tr><?php endforeach; ?>
</table></div></section>
</main></body></html>