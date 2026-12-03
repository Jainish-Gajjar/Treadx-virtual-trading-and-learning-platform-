<?php
require_once __DIR__.'/config.php';

$u = user();
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width,initial-scale=1"
    >

    <meta
        name="theme-color"
        content="#070a12"
    >

    <title><?= h($page_title ?? 'TreadX') ?></title>

    <!-- TreadX CSS -->
    <link
        rel="stylesheet"
        href="/projects/TreadX/assets/css/app.css?v=5"
    >

</head>

<body class="page-enter">

<header class="topbar">

    <a
        class="brand"
        href="/projects/TreadX/index.php"
    >
        Tread<span>X</span>
    </a>

    <button
        class="menu-toggle"
        id="menuToggle"
        aria-label="Open menu"
        aria-expanded="false"
    >
        ☰
    </button>

    <nav id="mainNav">

        <a href="/projects/TreadX/dashboard/dashboard.php">
            Dashboard
        </a>

        <a href="/projects/TreadX/learn/learn.php">
            Learn
        </a>

        <a href="/projects/TreadX/market/markets.php">
            Markets
        </a>

        <a href="/projects/TreadX/portfolio/portfolio.php">
            Portfolio
        </a>

        <a href="/projects/TreadX/watchlist/watchlist.php">
            Watchlist
        </a>

        <a href="/projects/TreadX/orders/orders.php">
            Orders
        </a>

        <a href="/projects/TreadX/leaderboard.php">
            Leaderboard
        </a>

        <a href="/projects/TreadX/profile/profile.php">
            Profile
        </a>

    </nav>

    <div class="top-user">

        <?php if ($u): ?>

            <span>
                <?= h($u['name']) ?>
            </span>

            <a
                class="logout"
                href="/projects/TreadX/auth/logout.php"
            >
                Logout
            </a>

        <?php endif; ?>

    </div>

</header>