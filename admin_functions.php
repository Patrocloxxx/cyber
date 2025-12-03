<?php

require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function check_admin() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
    if (!is_admin()) {
        header('Location: index.php');
        exit;
    }
}
?>