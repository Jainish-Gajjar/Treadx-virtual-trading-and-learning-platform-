<?php
require_once __DIR__ . '/includes/admin_auth.php';

$db = db();
$error = '';
$success = '';

try {
    $db->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(190) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $count = (int)$db->query("SELECT COUNT(*) FROM admins")->fetchColumn();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid name and email.';
        } elseif (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
        } else {
            $st = $db->prepare("INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)");
            $st->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $success = 'Admin account created successfully.';
            $count = 1;
        }
    }
} catch (Throwable $e) {
    $error = 'Database error. Make sure your existing TreadX database is running.';
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>TreadX Admin Setup</title>
<link rel="stylesheet" href="/projects/TreadX/assets/css/app.css?v=5">
<style>
body{min-height:100vh;display:grid;place-items:center;background:#070a12}
.box{width:min(430px,92vw);padding:30px}
.box input{width:100%;box-sizing:border-box;margin:7px 0 16px;padding:13px;border-radius:10px;border:1px solid #293246;background:#0d1220;color:#fff}
.box button{width:100%;padding:13px;border:0;border-radius:10px;cursor:pointer}
.msg{padding:11px;border-radius:9px;background:#12351f;color:#a7f3c5;margin-bottom:16px}
.err{padding:11px;border-radius:9px;background:#3b1515;color:#ffb4b4;margin-bottom:16px}
</style>
</head>
<body>
<section class="panel box">
<h1>Tread<span style="color:#36d399">X</span> Admin</h1>
<p class="muted">First-time administrator setup</p>

<?php if ($error): ?><div class="err"><?=h($error)?></div><?php endif; ?>
<?php if ($success): ?>
<div class="msg"><?=h($success)?></div>
<a class="btn" href="login.php">Go to Admin Login</a>
<?php elseif ($count > 0): ?>
<div class="msg">An admin account already exists.</div>
<a class="btn" href="login.php">Go to Admin Login</a>
<?php else: ?>
<form method="post">
<label>Admin Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" minlength="8" required>

<button class="btn green" type="submit">Create Admin</button>
</form>
<?php endif; ?>
</section>
</body>
</html>