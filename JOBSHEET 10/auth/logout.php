<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require __DIR__ . '/../includes/remember.php';
rememberHapusToken();   // hapus token di DB (kalau bisa) + cookie
session_destroy();
header('Location: login.php');
exit;
