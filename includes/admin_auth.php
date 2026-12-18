<?php
// includes/admin_auth.php - admin login (bcrypt password, CSRF, brute-force lock, session timeout)
require_once __DIR__ . '/secrets.php';
if (!function_exists('e')) { function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } }

const ADMIN_IDLE = 7200;     // 2 ghante idle = logout
const ADMIN_MAX_FAILS = 5;   // itni galat koshish ke baad lock
const ADMIN_LOCK_SEC  = 900; // 15 minute

function admin_https(){ return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'); }
function admin_start(){
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('dp_admin');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => admin_https(), 'httponly' => true, 'samesite' => 'Strict']);
    session_start();
}
function admin_headers(){
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    header('Cache-Control: no-store, max-age=0');
    header('X-Frame-Options: DENY');
    header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
}
function admin_csrf(){ admin_start(); if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function admin_csrf_ok(){ admin_start(); return !empty($_POST['csrf']) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']); }

// brute-force lock: IP (hash) ke hisaab se fail count, data/ folder me (web se band)
function admin_lockfile(){
    $d = dirname(__DIR__) . '/admin/_data'; if (!is_dir($d)) { @mkdir($d, 0755, true); @file_put_contents($d . '/.htaccess', "Require all denied\n"); @file_put_contents($d . '/index.html', ''); }
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    return $d . '/f_' . substr(sha1($ip . ADMIN_PASS_HASH), 0, 16) . '.json';
}
function admin_fails(){ $f = admin_lockfile(); $j = is_file($f) ? json_decode((string)@file_get_contents($f), true) : null; return is_array($j) ? $j : ['n' => 0, 't' => 0]; }
function admin_fail_add(){ $j = admin_fails(); if (time() - $j['t'] > ADMIN_LOCK_SEC) $j['n'] = 0; $j['n']++; $j['t'] = time(); @file_put_contents(admin_lockfile(), json_encode($j), LOCK_EX); }
function admin_fail_clear(){ @unlink(admin_lockfile()); }
function admin_locked(){ $j = admin_fails(); return $j['n'] >= ADMIN_MAX_FAILS && time() - $j['t'] < ADMIN_LOCK_SEC ? ADMIN_LOCK_SEC - (time() - $j['t']) : 0; }

function admin_logged(){
    admin_start();
    if (empty($_SESSION['ok'])) return false;
    if (time() - ($_SESSION['seen'] ?? 0) > ADMIN_IDLE) { $_SESSION = []; return false; }
    $_SESSION['seen'] = time(); return true;
}
function admin_logout(){ admin_start(); $_SESSION = []; session_destroy(); setcookie('dp_admin', '', time() - 3600, '/'); }

function admin_login_page($err = ''){
    $self = strtok($_SERVER['REQUEST_URI'], '?');
    ?><!DOCTYPE html><html lang="en-IN"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow,noarchive">
<title>Admin Login</title><link rel="icon" href="/favicon.ico"><link rel="stylesheet" href="/assets/admin.css">
</head><body class="lg"><main><form class="box" method="post" action="<?= e($self) ?>" autocomplete="off">
<img src="/images/logo-mark.png" width="56" height="56" alt="">
<h1>Admin Login</h1><p>Discounted Products</p>
<label for="pw">Password</label>
<input id="pw" type="password" name="pw" required autofocus autocomplete="current-password">
<input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
<button type="submit">Login</button>
<?php if ($err) echo '<div class="err" role="alert">' . e($err) . '</div>'; ?>
</form></main></body></html><?php
    exit;
}

// Har admin page ke upar: admin_require();
function admin_require(){
    admin_headers(); admin_start();
    if (isset($_GET['logout'])) { admin_logout(); header('Location: /admin/'); exit; }
    if (admin_logged()) return;
    $err = '';
    if (isset($_POST['pw'])) {
        if ($w = admin_locked()) { admin_login_page('Too many attempts. Try again in ' . ceil($w / 60) . ' min.'); }
        elseif (!admin_csrf_ok()) { $err = 'Session expired, please try again.'; }
        elseif (password_verify((string)$_POST['pw'], ADMIN_PASS_HASH)) {
            admin_fail_clear(); session_regenerate_id(true);
            $_SESSION['ok'] = 1; $_SESSION['seen'] = time(); $_SESSION['csrf'] = bin2hex(random_bytes(16));
            setcookie('dp_noc', '1', ['expires' => time() + 63072000, 'path' => '/', 'secure' => admin_https(), 'httponly' => true, 'samesite' => 'Lax']); // owner ke visits count nahi
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?')); exit;
        } else { admin_fail_add(); usleep(700000); $err = 'Wrong password.'; }
    }
    admin_login_page($err);
}
