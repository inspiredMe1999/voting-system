<?php

if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_only_cookies', 1);
    ini_set('session.use_strict_mode', 1);

    session_set_cookie_params([
        'lifetime' => 1800,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

if (!isset($_SESSION["last_regenerate"])) {

    session_regenerate_id(true);
    $_SESSION["last_regenerate"] = time();

} else {

    $interval = 60 * 30;

    if (time() - $_SESSION["last_regenerate"] >= $interval) {

        session_regenerate_id(true);
        $_SESSION["last_regenerate"] = time();
    }
}