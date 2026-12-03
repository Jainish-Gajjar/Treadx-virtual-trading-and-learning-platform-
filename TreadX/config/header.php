<?php

require_once __DIR__ . '/config.php';

$u = user();

?>

<header class="topbar">

    <a
        class="brand"
        href="../index.php"
    >
        Tread<span>X</span>
    </a>

    <nav>

        <a href="../dashboard/dashboard.php">
            Dashboard
        </a>

        <a href="../market/markets.php">
            Markets
        </a>

        <a href="../portfolio/portfolio.php">
            Portfolio
        </a>

        <a href="../watchlist/watchlist.php">
            Watchlist
        </a>

        <a href="../orders/orders.php">
            Orders
        </a>

    </nav>

    <div class="top-user">

        <?php if ($u): ?>

            <span>
                <?= h($u['name']) ?>
            </span>

            <a
                class="logout"
                href="../auth/logout.php"
            >
                Logout
            </a>

        <?php else: ?>

            <a
                class="btn small"
                href="../auth/login.php"
            >
                Login
            </a>

        <?php endif; ?>

    </div>

</header>