<?php

require_once __DIR__ . '/../config/config.php';

require_login();

$u = user();

if (is_post()) {
    $name = trim($_POST['name'] ?? '');

    if (strlen($name) < 2) {
        flash('error', 'Name is too short.');
    } else {
        db()
            ->prepare('UPDATE users SET name=? WHERE id=?')
            ->execute([$name, $u['id']]);

        flash('success', 'Profile updated successfully.');
    }
}

redirect('../profile/profile.php');