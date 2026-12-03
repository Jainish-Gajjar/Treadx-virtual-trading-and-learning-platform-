<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_admin();

$db = db();
$users = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stocks = (int)$db->query("SELECT COUNT(*) FROM stocks")->fetchColumn();
$orders = (int)$db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$watchlist = (int)$db->query("SELECT COUNT(*) FROM watchlist")->fetchColumn();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>TreadX Admin Dashboard</title>
<link rel="stylesheet" href="/projects/TreadX/assets/css/app.css?v=5">
<style>
.admin{max-width:1200px;margin:35px auto;padding:0 18px}
.nav{display:flex;gap:9px;flex-wrap:wrap;margin:20px 0}
.nav a{padding:10px 14px;border:1px solid #293246;border-radius:9px;text-decoration:none}
.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.card{padding:22px}.card strong{font-size:30px;display:block;margin-top:7px}
@media(max-width:800px){.cards{grid-template-columns:repeat(2,1fr)}}
@media(max-width:500px){.cards{grid-template-columns:1fr}}
</style>
</head>
<body>
<header class="topbar">
<a class="brand" href="/projects/TreadX/">Tread<span>X</span> Admin</a>
<div class="top-user"><span><?=h($_SESSION['admin_name'])?></span> <a class="logout" href="logout.php">Logout</a></div>
</header>

<main class="admin">
<h1>Admin Dashboard</h1>
<p class="muted">TreadX administration • Virtual learning platform</p>

<nav class="nav">
<a href="index.php">Dashboard</a>
<a href="users.php">Users</a>
<a href="stocks.php">Stocks</a>
<a href="orders.php">Orders</a>
<a href="leaderboard.php">Leaderboard</a>
<a href="logout.php">Logout</a>
</nav>

<section class="cards">
<div class="panel card"><span class="muted">Users</span><strong><?=$users?></strong></div>
<div class="panel card"><span class="muted">Stocks</span><strong><?=$stocks?></strong></div>
<div class="panel card"><span class="muted">Virtual Orders</span><strong><?=$orders?></strong></div>
<div class="panel card"><span class="muted">Watchlist Items</span><strong><?=$watchlist?></strong></div>
</section>

<section class="panel" style="margin-top:20px;padding:22px">
<h2>Admin Controls</h2>
<p class="muted">Use the navigation above to manage learners, virtual stocks, orders and the practice leaderboard.</p>
</section>
</main>
</body>
</html>