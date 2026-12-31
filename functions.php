<?php
date_default_timezone_set('Asia/Kuala_Lumpur');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$db = require __DIR__ . '/../config/database.php';
$db->exec("SET time_zone = '+08:00'");

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function csrf() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function check_csrf() {
    if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) { http_response_code(400); exit('Sesi tamat. Muat semula halaman.'); }
}
function input($k, $src = null) { $v = ($src ?? $_POST)[$k] ?? ''; return is_string($v) ? trim($v) : ''; }
function require_role(array $roles, $root = '../') {
    global $db;
    $s = $db->prepare('SELECT admin_id, full_name, role FROM admins WHERE admin_id = ? AND status = 1');
    $s->execute([$_SESSION['uid'] ?? 0]);
    $u = $s->fetch();
    if (!$u || !in_array($u['role'], $roles, true)) { header("Location: {$root}" . ($roles === ['admin'] ? 'admin_login.php' : 'login.php')); exit; }
    return $u;
}
function page($title, $root = '') {
    header('Cache-Control: no-store');
    echo '<!doctype html><html lang="ms"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<meta name="theme-color" content="#0b3768">'
       . '<title>' . e($title) . '</title><link rel="stylesheet" href="' . $root . 'assets/style.css"></head><body>'
       . '<div class="page-background" aria-hidden="true"></div>'
       . '<header class="site-header"><div class="brand-wrap">'
       . '<img class="brand-logo mrc-logo" src="' . $root . 'assets/images/mrc-logo.webp" alt="Melaka River Cruise">'
       . '<div class="brand-divider"></div>'
       . '<img class="brand-logo ppspm-logo" src="' . $root . 'assets/images/ppspm-logo.webp" alt="PPSPM">'
       . '</div><div class="header-caption"><span>PORTAL RASMI</span><strong>REDEMPTION MELAKA</strong></div></header>'
       . '<main class="page-main"><div class="form-card"><div class="form-heading"><span class="heading-line"></span><h1>' . e($title) . '</h1><p>Sila lengkapkan maklumat di bawah dengan tepat.</p></div>';
}
function page_end() { echo '</div><footer class="site-footer">Perbadanan Pembangunan Sungai dan Pantai Melaka (PPSPM) <span>•</span> Melaka River Cruise</footer></main></body></html>'; }
