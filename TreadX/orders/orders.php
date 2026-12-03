<?php

require_once __DIR__ . '/../config/config.php';

require_login();

$orders = user_orders($_SESSION['user_id']);

$page_title = 'Orders';

include __DIR__ . '/../config/page_top.php';

?>

<main class="container">

    <div class="section-title">

        <div>

            <span class="tag">
                ORDER HISTORY
            </span>

            <h1>
                All Orders
            </h1>

            <p class="muted">
                Every completed virtual trade is stored in MySQL.
            </p>

        </div>

    </div>

    <div class="panel table-wrap reveal">

        <table class="table">

            <tr>
                <th>Date</th>
                <th>Symbol</th>
                <th>Side</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
                <th>Type</th>
                <th>Status</th>
            </tr>

            <?php foreach ($orders as $o): ?>

                <tr>

                    <td>
                        <?= h(
                            date(
                                'd M Y, h:i A',
                                strtotime($o['created_at'])
                            )
                        ) ?>
                    </td>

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
                        <?= $o['qty'] ?>
                    </td>

                    <td>
                        <?= money($o['price']) ?>
                    </td>

                    <td>
                        <?= money($o['total']) ?>
                    </td>

                    <td>
                        <?= h($o['order_type']) ?>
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
                        colspan="8"
                        class="empty"
                    >
                        No orders yet.
                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</main>

<?php

include __DIR__ . '/../config/footer.php';

?>