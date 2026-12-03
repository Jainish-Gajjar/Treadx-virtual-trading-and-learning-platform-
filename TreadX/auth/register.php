<?php

require_once __DIR__ . '/../config/config.php';

require_database();

if (!empty($_SESSION['user_id'])) {
    redirect('../dashboard/dashboard.php');
}

$err = '';

if (is_post()) {

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($name) < 2) {

        $err = 'Enter your full name.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $err = 'Enter a valid email.';

    } elseif (strlen($pass) < 6) {

        $err = 'Password must be at least 6 characters.';

    } elseif ($pass !== $confirm) {

        $err = 'Passwords do not match.';

    } else {

        $st = db()->prepare(
            'SELECT id FROM users WHERE email=? LIMIT 1'
        );

        $st->execute([$email]);

        if ($st->fetch()) {

            $err = 'Email is already registered.';

        } else {

            $st = db()->prepare(
                'INSERT INTO users(name,email,password,balance)
                 VALUES(?,?,?,1000000.00)'
            );

            $st->execute([
                $name,
                $email,
                password_hash(
                    $pass,
                    PASSWORD_DEFAULT
                )
            ]);

            $_SESSION['user_id'] =
                (int) db()->lastInsertId();

            redirect('../dashboard/dashboard.php');
        }
    }
}

?>

<!doctype html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width,initial-scale=1"
    >

    <title>Register • TreadX</title>

    <link
        rel="stylesheet"
        href="../assets/css/app.css?v=3"
    >

</head>

<body>

    <div class="form-card">

        <a
            class="brand"
            href="../index.php"
        >
            Tread<span>X</span>
        </a>

        <h1>Create account</h1>

        <p class="muted">
            Get ₹10,00,000 virtual balance.
        </p>

        <?php if ($err): ?>

            <div class="error">
                <?= h($err) ?>
            </div>

        <?php endif; ?>

        <form method="post">

            <div class="form-group">

                <label>Full Name</label>

                <input
                    class="input"
                    name="name"
                    required
                >

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                    class="input"
                    type="email"
                    name="email"
                    required
                >

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    class="input"
                    type="password"
                    name="password"
                    minlength="6"
                    required
                >

            </div>

            <div class="form-group">

                <label>Confirm Password</label>

                <input
                    class="input"
                    type="password"
                    name="confirm_password"
                    minlength="6"
                    required
                >

            </div>

            <button
                class="btn"
                style="width:100%"
            >
                Create Account →
            </button>

        </form>

        <p class="auth-link">
            Already registered?
            <a href="login.php">
                Login
            </a>
        </p>

    </div>

</body>

</html>