<?php

require_once __DIR__ . '/../config/config.php';

require_login();

$u = user();

$list = user_watchlist($u['id']);

$page_title = 'Watchlist';

include __DIR__ . '/../config/page_top.php';

?>

<main class="container">

    <div class="section-title">

        <div>

            <span class="tag">
                WATCHLIST
            </span>

            <h1>
                My Watchlist
            </h1>

            <p class="muted">
                Track your selected markets with live simulator prices.
            </p>

        </div>

        <a
            class="btn small"
            href="../market/markets.php"
        >
            + Add Stocks
        </a>

    </div>

    <div class="grid grid3 stagger">

        <?php foreach ($list as $row): ?>

            <?php
            $sym = $row['symbol'];
            $p = current_price($sym);
            ?>

            <div class="card stock-card">

                <div>

                    <span class="symbol">
                        <?= h($sym) ?>
                    </span>

                    <p class="muted">
                        <?= h($row['name']) ?>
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
                            (float) $row['change_pct'] >= 0
                                ? 'up'
                                : 'down'
                        ) ?>"
                    >
                        <?= (
                            (float) $row['change_pct'] >= 0
                                ? '+'
                                : ''
                        ) . number_format(
                            (float) $row['change_pct'],
                            2
                        ) ?>%
                    </div>

                    <div class="watch-actions">

                        <a
                            class="muted"
                            href="../market/chart.php?symbol=<?= urlencode($sym) ?>"
                        >
                            Open →
                        </a>

                        <form
                            method="post"
                            action="../api/watchlist.php"
                        >

                            <input
                                type="hidden"
                                name="symbol"
                                value="<?= h($sym) ?>"
                            >

                            <input
                                type="hidden"
                                name="action"
                                value="REMOVE"
                            >

                            <button
                                class="link-btn"
                                type="submit"
                            >
                                Remove
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

        <?php if (!$list): ?>

            <div class="panel empty">
                Your watchlist is empty.
                Open Markets and add a stock.
            </div>

        <?php endif; ?>

    </div>

</main>

<script src="../assets/js/dynamic.js"></script>

<?php

include __DIR__ . '/../config/footer.php';

?>