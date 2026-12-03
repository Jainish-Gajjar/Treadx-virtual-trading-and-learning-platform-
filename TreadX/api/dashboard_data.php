<?php

require_once __DIR__ . '/../config/config.php';

require_login();

header('Content-Type: application/json; charset=utf-8');

$u = user();
$holdings = user_holdings($u['id']);

$value = 0;

foreach ($holdings as $h) {
    $value += (int) $h['qty'] * current_price($h['symbol']);
}

echo json_encode([
    'ok' => true,
    'balance' => (float) $u['balance'],
    'portfolio' => (float) $value,
    'holdings' => count($holdings),
    'orders' => (int) db()
        ->query(
            'SELECT COUNT(*) FROM orders WHERE user_id=' . (int) $u['id']
        )
        ->fetchColumn(),
    'watchlist' => (int) db()
        ->query(
            'SELECT COUNT(*) FROM watchlist WHERE user_id=' . (int) $u['id']
        )
        ->fetchColumn(),
    'updated_at' => date('H:i:s')
]);