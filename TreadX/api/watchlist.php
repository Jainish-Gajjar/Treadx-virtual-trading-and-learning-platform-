<?php

require_once __DIR__ . '/../config/config.php';

require_login();

$u = user();

$sym = strtoupper(
    trim($_POST['symbol'] ?? $_GET['symbol'] ?? '')
);

$action = strtoupper(
    $_POST['action'] ?? $_GET['action'] ?? 'ADD'
);

if (stock($sym)) {

    if ($action === 'REMOVE') {

        db()
            ->prepare(
                'DELETE FROM watchlist
                 WHERE user_id=? AND symbol=?'
            )
            ->execute([
                $u['id'],
                $sym
            ]);

    } else {

        db()
            ->prepare(
                'INSERT IGNORE INTO watchlist(user_id,symbol)
                 VALUES(?,?)'
            )
            ->execute([
                $u['id'],
                $sym
            ]);
    }
}

redirect('../watchlist/watchlist.php');