<?php

require_once __DIR__ . '/../config/config.php';

require_database();

if (!empty($_SESSION['user_id'])) {
    redirect('../dashboard/dashboard.php');
}

$err = flash('error');

if (is_post()) {

    $email = strtolower(
        trim($_POST['email'] ?? '')
    );

    $password = $_POST['password'] ?? '';

    $st = db()->prepare(
        'SELECT * FROM users WHERE email=? LIMIT 1'
    );

    $st->execute([$email]);

    $found = $st->fetch();

    if (
        $found &&
        password_verify(
            $password,
            $found['password']
        )
    ) {
        session_regenerate_id(true);

        $_SESSION['user_id'] =
            (int) $found['id'];

        redirect('../dashboard/dashboard.php');
    }

    $err = 'Invalid email or password.';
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

    <title>Login • TreadX</title>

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

        <h1>Welcome back</h1>

        <p class="muted">
            Login to your virtual trading account.
        </p>

        <?php if ($err): ?>

            <div class="error">
                <?= h($err) ?>
            </div>

        <?php endif; ?>

        <form method="post">

            <div class="form-group">

                <label>Email</label>

                <input
                    class="input"
                    type="email"
                    name="email"
                    required
                    autocomplete="email"
                >

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    class="input"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                >

            </div>

            <button
                class="btn"
                style="width:100%"
            >
                Login →
            </button>

        </form>

        <p class="auth-link">
            New learner?
            <a href="register.php">
                Create account
            </a>
        </p>

        <p class="auth-link">
            <a href="../index.php">
                ← Back to Home
            </a>
        </p>

    </div>

</body>

</html>