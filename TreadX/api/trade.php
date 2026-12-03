<?php

require_once __DIR__ . '/../config/config.php';

require_login();

if (!is_post()) {
    redirect('../market/markets.php');
}

$session = market_status();

if (!$session['open']) {
    flash(
        'error',
        'Virtual market order blocked: ' . $session['label']
    );

    $sym = strtoupper(trim($_POST['symbol'] ?? ''));

    redirect(
        '../market/chart.php?symbol=' . urlencode($sym)
    );
}

$u = user();

$symbol = strtoupper(trim($_POST['symbol'] ?? ''));
$side = strtoupper($_POST['side'] ?? '');
$qty = (int) ($_POST['qty'] ?? 0);
$type = strtoupper($_POST['order_type'] ?? 'MARKET');

$s = stock($symbol);

if (
    !$s ||
    !in_array($side, ['BUY', 'SELL'], true) ||
    $qty < 1
) {
    flash('error', 'Invalid virtual trade request.');

    redirect(
        '../market/chart.php?symbol=' . urlencode($symbol)
    );
}

$price = current_price($symbol);
$total = round($price * $qty, 2);

$pdo = db();

try {
    $pdo->beginTransaction();

    if ($side === 'BUY') {

        $st = $pdo->prepare(
            'SELECT balance FROM users WHERE id=? FOR UPDATE'
        );

        $st->execute([$u['id']]);

        $balance = (float) $st->fetchColumn();

        if ($balance < $total) {
            throw new Exception('Insufficient virtual balance.');
        }

        $pdo->prepare(
            'UPDATE users SET balance=balance-? WHERE id=?'
        )->execute([
            $total,
            $u['id']
        ]);

        $st = $pdo->prepare(
            'SELECT qty,avg_price
             FROM holdings
             WHERE user_id=? AND symbol=?
             FOR UPDATE'
        );

        $st->execute([
            $u['id'],
            $symbol
        ]);

        $h = $st->fetch();

        if ($h) {

            $newQty = (int) $h['qty'] + $qty;

            $avg = round(
                (
                    ((int) $h['qty'] * (float) $h['avg_price'])
                    + $total
                ) / $newQty,
                2
            );

            $pdo->prepare(
                'UPDATE holdings
                 SET qty=?,avg_price=?
                 WHERE user_id=? AND symbol=?'
            )->execute([
                $newQty,
                $avg,
                $u['id'],
                $symbol
            ]);

        } else {

            $pdo->prepare(
                'INSERT INTO holdings
                 (user_id,symbol,qty,avg_price)
                 VALUES(?,?,?,?)'
            )->execute([
                $u['id'],
                $symbol,
                $qty,
                $price
            ]);
        }

    } else {

        $st = $pdo->prepare(
            'SELECT qty
             FROM holdings
             WHERE user_id=? AND symbol=?
             FOR UPDATE'
        );

        $st->execute([
            $u['id'],
            $symbol
        ]);

        $h = $st->fetch();

        if (
            !$h ||
            (int) $h['qty'] < $qty
        ) {
            throw new Exception(
                'You do not own enough virtual shares to sell.'
            );
        }

        $newQty = (int) $h['qty'] - $qty;

        if ($newQty === 0) {

            $pdo->prepare(
                'DELETE FROM holdings
                 WHERE user_id=? AND symbol=?'
            )->execute([
                $u['id'],
                $symbol
            ]);

        } else {

            $pdo->prepare(
                'UPDATE holdings
                 SET qty=?
                 WHERE user_id=? AND symbol=?'
            )->execute([
                $newQty,
                $u['id'],
                $symbol
            ]);
        }

        $pdo->prepare(
            'UPDATE users
             SET balance=balance+?
             WHERE id=?'
        )->execute([
            $total,
            $u['id']
        ]);
    }

    $pdo->prepare(
        'INSERT INTO orders
         (user_id,symbol,side,qty,price,total,order_type,status)
         VALUES(?,?,?,?,?,?,?,?)'
    )->execute([
        $u['id'],
        $symbol,
        $side,
        $qty,
        $price,
        $total,
        $type,
        'COMPLETED'
    ]);

    $pdo->commit();

    flash(
        'success',
        "$side virtual order completed: $qty $symbol at " . money($price)
    );

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    flash('error', $e->getMessage());
}

redirect(
    '../market/chart.php?symbol=' . urlencode($symbol)
);