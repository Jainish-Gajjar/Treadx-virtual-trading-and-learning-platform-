<?php

require_once __DIR__ . '/../config/config.php';

require_database();

header('Content-Type: application/json; charset=utf-8');

$result = [];

foreach (stocks() as $s) {
    $result[] = [
        'symbol'   => $s['symbol'],
        'name'     => $s['name'],
        'exchange' => $s['exchange'],
        'price'    => current_price($s['symbol']),
        'change'   => (float) $s['change_pct'],
        'tvSymbol' => $s['tv_symbol'],
    ];
}

echo json_encode(
    [
        'ok'         => true,
        'updated_at' => date('H:i:s'),
        'market'     => market_status(),
        'data'       => $result,
    ],
    JSON_UNESCAPED_UNICODE
);