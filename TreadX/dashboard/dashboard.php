<?php

require_once __DIR__ . '/../config/config.php';

require_login();

$u = user();

$holdings = user_holdings($u['id']);
$orders = user_orders($u['id'], 5);
$value = portfolio_value($u['id']);

$page_title = 'Dashboard';

include __DIR__ . '/../config/page_top.php';

?>

<main class="container">

    <div class="section-title">

        <div>

            <span class="tag">
                WELCOME BACK
            </span>

            <h1>
                Trading Dashboard
            </h1>

            <p class="muted">
                Learn, practice and track your virtual portfolio.
            </p>

        </div>

        <div class="stat balance-stat">

            <span>
                AVAILABLE BALANCE
            </span>

            <strong id="balance">
                <?= money($u['balance']) ?>
            </strong>

            <small
                id="dashboardUpdated"
                class="muted"
            >
                Live simulator
            </small>

        </div>

    </div>

    <div
        class="grid grid4 stagger"
        id="dashboardStats"
    >

        <div class="stat">

            <span>
                Portfolio Value
            </span>

            <strong data-stat="portfolio">
                <?= money($value) ?>
            </strong>

        </div>

        <div class="stat">

            <span>
                Holdings
            </span>

            <strong data-stat="holdings">
                <?= count($holdings) ?>
            </strong>

        </div>

        <div class="stat">

            <span>
                Total Orders
            </span>

            <strong data-stat="orders">
                <?= count(user_orders($u['id'])) ?>
            </strong>

        </div>

        <div class="stat">

            <span>
                Watchlist
            </span>

            <strong data-stat="watchlist">
                <?= count(user_watchlist($u['id'])) ?>
            </strong>

        </div>

    </div>

    <div class="section-title reveal">

        <h2>
            Popular Markets
        </h2>

        <a
            class="btn small"
            href="../market/markets.php"
        >
            View All
        </a>

    </div>

    <div class="grid grid4 stagger">

        <?php
        foreach (
            ['RELIANCE', 'TATAMOTORS', 'HDFCBANK', 'INFY']
            as $sym
        ):
            $s = stock($sym);
            $p = current_price($sym);
        ?>

            <a
                class="card stock-card"
                href="../market/chart.php?symbol=<?= urlencode($sym) ?>"
            >

                <div>

                    <span class="symbol">
                        <?= h($sym) ?>
                    </span>

                    <p class="muted">
                        <?= h($s['name']) ?>
                    </p>

                </div>

                <div class="price">

                    <strong
                        data-price-symbol="<?= h($sym) ?>"
                    >
                        <?= money($p) ?>
                    </strong>

                    <div
                        class="<?= (
                            (float) $s['change_pct'] >= 0
                                ? 'up'
                                : 'down'
                        ) ?>"
                    >
                        <?= (
                            (float) $s['change_pct'] >= 0
                                ? '+'
                                : ''
                        ) . number_format(
                            (float) $s['change_pct'],
                            2
                        ) ?>%
                    </div>

                </div>

            </a>

        <?php endforeach; ?>

    </div>

    <div class="section-title reveal">

        <h2>
            Recent Orders
        </h2>

        <a
            href="../orders/orders.php"
            class="muted"
        >
            View history →
        </a>

    </div>

    <div class="panel table-wrap reveal">

        <table class="table">

            <tr>
                <th>Symbol</th>
                <th>Side</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
                <th>Status</th>
            </tr>

            <?php foreach ($orders as $o): ?>

                <tr>

                    <td class="symbol">
                        <?= h($o['symbol']) ?>
                    </td>

                    <td
                        class="<?= (
                            strtolower($o['side']) === 'buy'
                                ? 'up'
                                : 'down'
                        ) ?>"
                    >
                        <?= h($o['side']) ?>
                    </td>

                    <td>
                        <?= h($o['qty']) ?>
                    </td>

                    <td>
                        <?= money($o['price']) ?>
                    </td>

                    <td>
                        <?= money($o['total']) ?>
                    </td>

                    <td>

                        <span class="pill">
                            <?= h($o['status']) ?>
                        </span>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (!$orders): ?>

                <tr>

                    <td
                        colspan="6"
                        class="empty"
                    >
                        No trades yet. Open Markets to place your
                        first virtual order.
                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</main>

<script src="../assets/js/dashboard.js"></script>

<?php

include __DIR__ . '/../config/footer.php';

?>