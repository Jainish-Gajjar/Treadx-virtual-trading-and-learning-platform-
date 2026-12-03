<?php
require_once __DIR__ . '/includes/admin_auth.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $st = db()->prepare("SELECT id,name,email,password_hash FROM admins WHERE email=? LIMIT 1");
        $st->execute([$email]);
        $admin = $st->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: index.php');
            exit;
        }
    } catch (Throwable $e) {}

    $error = 'Invalid admin email or password.';
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>TreadX Admin Login</title>
<link rel="stylesheet" href="/projects/TreadX/assets/css/app.css?v=5">
<style>
body{min-height:100vh;display:grid;place-items:center;background:#070a12}
.box{width:min(430px,92vw);padding:30px}
.box input{width:100%;box-sizing:border-box;margin:7px 0 16px;padding:13px;border-radius:10px;border:1px solid #293246;background:#0d1220;color:#fff}
.box button{width:100%;padding:13px;border:0;border-radius:10px;cursor:pointer}
.err{padding:11px;border-radius:9px;background:#3b1515;color:#ffb4b4;margin-bottom:16px}
</style>
</head>
<body>
<section class="panel box">
<h1>Tread<span style="color:#36d399">X</span> Admin</h1>
<p class="muted">Administrator login</p>
<?php if ($error): ?><div class="err"><?=h($error)?></div><?php endif; ?>
<form method="post">
<label>Email</label>
<input type="email" name="email" required>
<label>Password</label>
<input type="password" name="password" required>
<button class="btn green" type="submit">Login</button>
</form>
<p style="margin-top:18px"><a href="../">← Back to TreadX</a></p>
</section>
</body>
</html>