<?php
require_once __DIR__ . '/../config/config.php';

require_login();

$u = user();
$holdings = user_holdings($u['id']);

$invested = 0;
$value = 0;

foreach ($holdings as $h) {
    $invested += (int)$h['qty'] * (float)$h['avg_price'];
    $value += (int)$h['qty'] * current_price($h['symbol']);
}

$pnl = $value - $invested;

$page_title = 'Portfolio';

include __DIR__ . '/../config/page_top.php';
?>

<main class="container">

    <div class="section-title">
        <div>
            <span class="tag">PORTFOLIO</span>
            <h1>Your Holdings</h1>
            <p class="muted">Values refresh automatically.</p>
        </div>
    </div>

    <div class="grid grid4 stagger" id="portfolioStats">

        <div class="stat">
            <span>Cash Balance</span>
            <strong data-stat="balance">
                <?= money($u['balance']) ?>
            </strong>
        </div>

        <div class="stat">
            <span>Invested</span>
            <strong>
                <?= money($invested) ?>
            </strong>
        </div>

        <div class="stat">
            <span>Market Value</span>
            <strong data-stat="portfolio">
                <?= money($value) ?>
            </strong>
        </div>

        <div class="stat">
            <span>Unrealized P&amp;L</span>
            <strong class="<?= ($pnl >= 0 ? 'up' : 'down') ?>">
                <?= money($pnl) ?>
            </strong>
        </div>

    </div>

    <div class="panel reveal" style="margin-top:20px">

        <div class="table-wrap">

            <table class="table">

                <tr>
                    <th>Stock</th>
                    <th>Qty</th>
                    <th>Avg Price</th>
                    <th>Current</th>
                    <th>Value</th>
                    <th>P&amp;L</th>
                    <th></th>
                </tr>

                <?php foreach ($holdings as $h): ?>

                    <?php
                    $cp = current_price($h['symbol']);
                    $pl = ($cp - $h['avg_price']) * $h['qty'];
                    ?>

                    <tr>

                        <td class="symbol">
                            <?= h($h['symbol']) ?>
                        </td>

                        <td>
                            <?= $h['qty'] ?>
                        </td>

                        <td>
                            <?= money($h['avg_price']) ?>
                        </td>

                        <td data-price-symbol="<?= h($h['symbol']) ?>">
                            <?= money($cp) ?>
                        </td>

                        <td>
                            <?= money($cp * $h['qty']) ?>
                        </td>

                        <td class="<?= ($pl >= 0 ? 'up' : 'down') ?>">
                            <?= money($pl) ?>
                        </td>

                        <td>
                            <a class="btn small"
                               href="../market/chart.php?symbol=<?= h($h['symbol']) ?>">
                                Trade
                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (!$holdings): ?>

                    <tr>
                        <td colspan="7" class="empty">
                            No holdings yet. Visit Markets to buy virtual shares.
                        </td>
                    </tr>

                <?php endif; ?>

            </table>

        </div>

    </div>

</main>

<script src="../assets/js/dynamic.js"></script>

<?php include __DIR__ . '/../config/footer.php'; ?>
