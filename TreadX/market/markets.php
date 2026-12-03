<?php

require_once __DIR__ . '/../config/config.php';

require_database();

$page_title = 'Markets';

$rows = stocks();

include __DIR__ . '/../config/page_top.php';

?>

<main class="container">

    <div class="section-title">

        <div>

            <span class="tag">
                INDIAN MARKET
            </span>

            <h1>
                Explore Markets
            </h1>

            <p class="muted">
                Search, filter and open exchange-qualified
                TradingView charts.
            </p>

        </div>

        <div class="live-status">

            <span
                id="marketDot"
                class="live-dot"
            ></span>

            <span id="marketUpdated">
                Checking NSE market status…
            </span>

        </div>

    </div>

    <section class="panel market-tools">

        <div class="search-wrap">

            <span>
                🔎
            </span>

            <input
                id="marketSearch"
                class="input"
                placeholder="Search Reliance, TCS, Infosys, NIFTY…"
                autocomplete="off"
            >

        </div>

        <div class="filter-pills">

            <button
                class="filter-pill active"
                data-filter="ALL"
            >
                All
            </button>

            <button
                class="filter-pill"
                data-filter="NSE"
            >
                NSE
            </button>

            <button
                class="filter-pill"
                data-filter="BSE"
            >
                BSE
            </button>

            <button
                class="filter-pill"
                data-filter="MCX"
            >
                MCX
            </button>

        </div>

    </section>

    <div
        id="marketSessionBanner"
        class="market-session-banner reveal"
    >
        Checking Indian market session…
    </div>

    <div
        class="grid grid3 market-grid stagger"
        id="marketGrid"
    >

        <?php foreach ($rows as $s): ?>

            <?php
            $p = current_price($s['symbol']);
            ?>

            <a
                class="card stock-card market-item"
                data-symbol="<?= h($s['symbol']) ?>"
                data-name="<?= h(strtolower($s['name'])) ?>"
                data-exchange="<?= h($s['exchange']) ?>"
                href="chart.php?symbol=<?= urlencode($s['symbol']) ?>"
            >

                <div>

                    <span class="symbol">
                        <?= h($s['symbol']) ?>
                    </span>

                    <p class="muted">
                        <?= h($s['name']) ?>
                        •
                        <?= h($s['exchange']) ?>
                    </p>

                </div>

                <div class="price">

                    <strong
                        data-price-symbol="<?= h($s['symbol']) ?>"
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

    <div
        id="noMarkets"
        class="panel empty"
        style="display:none"
    >
        No matching market found.
    </div>

</main>

<script src="../assets/js/market.js"></script>

<script src="../assets/js/dynamic.js"></script>

<?php

include __DIR__ . '/../config/footer.php';

?>