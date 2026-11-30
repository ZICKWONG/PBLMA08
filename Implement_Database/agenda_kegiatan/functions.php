<?php
// functions.php — helper bersama (escape, format, auth)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escape output agar aman dari XSS */
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/** "2026-10-12" -> "12 Okt 2026" (gaya wireframe) */
function format_tanggal($iso) {
    if (!$iso) return "-";
    $bulan = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];
    $ts = strtotime($iso);
    if ($ts === false) return e($iso);
    return date("j", $ts) . " " . $bulan[(int)date("n", $ts) - 1] . " " . date("Y", $ts);
}

/** "09:00:00" / "09:00" -> "09.00" (gaya wireframe) */
function format_jam($jam) {
    if (!$jam) return "-";
    return substr($jam, 0, 5) . "." . substr($jam, 6, 2);
}

/** Wajib login; jika belum, tendang ke login.php */
function require_login() {
    if (empty($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}

/** Hanya admin yang boleh; anggota ditendang ke dashboard */
function require_admin() {
    require_login();
    if ($_SESSION['user']['role'] !== 'admin') {
        header("Location: dashboard.php");
        exit;
    }
}

/** Login sebagai admin? */
function is_admin() {
    return !empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

/** Ambil user yang sedang login */
function current_user() {
    return $_SESSION['user'] ?? null;
}

/** Pesan sukses/gagal sekali tampil (flash) */
function set_flash($msg, $type = 'ok') {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function get_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}
