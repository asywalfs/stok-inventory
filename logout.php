<?php

// =========================
// SESSION
// =========================
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// =========================
// HAPUS SESSION
// =========================
$_SESSION = [];

session_unset();
session_destroy();

// =========================
// HAPUS COOKIE SESSION
// =========================
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// =========================
// REDIRECT
// =========================
header("Location: login.php");
exit;
