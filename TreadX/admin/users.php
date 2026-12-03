<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_admin();

$db = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['user_id'] ?? 0);
    $balance = (float)($_POST['balance'] ?? 0);

    if ($id > 0 && $balance >= 0) {
        $st = $db->prepare("UPDATE users SET balance=? WHERE id=?");
        $st->execute([$balance, $id]);
    }
    header('Location: users.php');
    exit;
}

$rows = $db->query("SELECT id,name,email,balance,created_at FROM users ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Users - TreadX Admin</title>
<link rel="stylesheet" href="/projects/TreadX/assets/css/app.css?v=5">
</head><body>
<header class="topbar"><a class="brand" href="index.php">Tread<span>X</span> Admin</a><div class="top-user"><a href="logout.php">Logout</a></div></header>
<main class="container">
<div class="section-title"><div><span class="tag">ADMIN</span><h1>Users</h1><p class="muted">View learners and manage virtual cash.</p></div></div>
<section class="panel"><div class="table-wrap"><table class="table">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Virtual Cash</th><th>Joined</th><th>View</th></tr>
<?php foreach($rows as $r): ?>
<tr>
<td><?=h($r['id'])?></td><td><?=h($r['name'])?></td><td><?=h($r['email'])?></td>
<td><form method="post" style="display:flex;gap:6px"><input type="hidden" name="user_id" value="<?=h($r['id'])?>"><input class="input" style="max-width:150px" type="number" step="0.01" min="0" name="balance" value="<?=h($r['balance'])?>"><button class="btn small">Save</button></form></td>
<td><?=h($r['created_at'])?></td><td><a class="ghost small" href="user_view.php?id=<?=h($r['id'])?>">View</a></td>
</tr>
<?php endforeach; ?>
</table></div></section>
</main></body></html>