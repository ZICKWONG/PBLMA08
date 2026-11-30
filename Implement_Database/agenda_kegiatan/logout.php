<?php
// logout.php — hapus sesi, kembali ke layar login
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION = [];
session_destroy();
header("Location: login.php");
exit;
