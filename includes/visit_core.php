<?php
/**
 * includes/visit_core.php - visitor tracking engine (SQLite). Public beacon: /visit.php?t=1 ; dashboard: /admin/visits.php
 *
 *  TRACKING : index.php me ye script daalo (</body> se pehle):
 *    <script>(function(){var u='visit.php?t=1&p='+encodeURIComponent(location.pathname+location.search)+'&r='+encodeURIComponent(document.referrer);if(navigator.sendBeacon){navigator.sendBeacon(u)}else{fetch(u,{keepalive:true})}})();</script>
 *
 *  DASHBOARD: https://aapki-site.com/visit.php  (neeche ADMIN_PASSWORD badalna zaruri hai)
 */
date_default_timezone_set('Asia/Kolkata');

// ================== SETTINGS ==================
const DB_KEY         = '3092a5a8c052d223';      // data folder ka secret naam (mat badlo, warna purana data alag ho jayega)
const SESSION_GAP    = 1800;                    // 30 min baad wahi banda = nayi visit
const ONLINE_WINDOW  = 300;                     // "Online now" = pichle 5 min
const KEEP_DAYS      = 400;                     // itne din ka detailed data rakhna
// ==============================================

if (!function_exists('e')) { function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } }
function isHttps() { return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'); }

// ---------- Database (SQLite) ----------
function db() {
    static $pdo = null;
    if ($pdo) return $pdo;
    if (!extension_loaded('pdo_sqlite')) { http_response_code(500); exit('pdo_sqlite extension is server par enabled nahi hai.'); }
    $dir = dirname(__DIR__) . '/visit_data_' . DB_KEY;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
        @file_put_contents($dir . '/.htaccess', "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
        @file_put_contents($dir . '/index.html', '');
    }
    if (!is_dir($dir) || !is_writable($dir)) $dir = dirname(__DIR__);
    $pdo = new PDO('sqlite:' . $dir . '/visits_' . DB_KEY . '.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA busy_timeout=4000');
    $pdo->exec('CREATE TABLE IF NOT EXISTS visitors (vid TEXT PRIMARY KEY, first_seen INTEGER, last_seen INTEGER, visits INTEGER, pageviews INTEGER, device TEXT, browser TEXT, os TEXT, ref TEXT)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS hits (id INTEGER PRIMARY KEY AUTOINCREMENT, ts INTEGER, day TEXT, hour INTEGER, vid TEXT, is_new INTEGER, new_session INTEGER, page TEXT, ref TEXT, device TEXT, browser TEXT, os TEXT, iph TEXT)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS i_hits_day ON hits(day)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS i_hits_ts ON hits(ts)');
    return $pdo;
}

// ---------- User agent parsing ----------
function parseUA($ua) {
    if (preg_match('/iPad|Tablet|PlayBook|Silk/i', $ua) || (preg_match('/Android/i', $ua) && !preg_match('/Mobile/i', $ua))) $dev = 'Tablet';
    elseif (preg_match('/Mobi|iPhone|iPod|Windows Phone/i', $ua)) $dev = 'Mobile';
    else $dev = 'Desktop';

    if (preg_match('/Instagram/i', $ua)) $br = 'Instagram App';
    elseif (preg_match('/FBAN|FBAV/i', $ua)) $br = 'Facebook App';
    elseif (preg_match('/Edg(e|A|iOS)?\//i', $ua)) $br = 'Edge';
    elseif (preg_match('/OPR\/|Opera/i', $ua)) $br = 'Opera';
    elseif (preg_match('/SamsungBrowser/i', $ua)) $br = 'Samsung Internet';
    elseif (preg_match('/UCBrowser/i', $ua)) $br = 'UC Browser';
    elseif (preg_match('/Firefox|FxiOS/i', $ua)) $br = 'Firefox';
    elseif (preg_match('/Chrome|CriOS/i', $ua)) $br = 'Chrome';
    elseif (preg_match('/Safari/i', $ua)) $br = 'Safari';
    elseif (preg_match('/MSIE|Trident/i', $ua)) $br = 'Internet Explorer';
    else $br = 'Other';

    if (preg_match('/Windows Phone/i', $ua)) $os = 'Windows Phone';
    elseif (preg_match('/Android/i', $ua)) $os = 'Android';
    elseif (preg_match('/iPhone|iPad|iPod/i', $ua)) $os = 'iOS';
    elseif (preg_match('/Windows/i', $ua)) $os = 'Windows';
    elseif (preg_match('/Mac OS X|Macintosh/i', $ua)) $os = 'macOS';
    elseif (preg_match('/CrOS/i', $ua)) $os = 'ChromeOS';
    elseif (preg_match('/Linux/i', $ua)) $os = 'Linux';
    else $os = 'Other';
    return [$dev, $br, $os];
}

// ---------- TRACK (beacon) ----------
function track() {
    header('Cache-Control: no-store');
    $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 300);
    $botRe = '/bot|crawl|spider|slurp|facebookexternalhit|preview|headless|phantom|curl|wget|python|java\/|httpclient|scrapy|lighthouse|pingdom|uptime|monitor|axios|go-http|libwww|node-fetch/i';
    http_response_code(204);
    if ($ua === '' || preg_match($botRe, $ua) || isset($_COOKIE['dp_noc'])) return;   // bot ya admin = count nahi

    $now = time(); $day = date('Y-m-d', $now); $hour = (int)date('G', $now);
    $vid = $_COOKIE['dp_vid'] ?? '';
    if (!preg_match('/^[a-f0-9]{16}$/', $vid)) $vid = bin2hex(random_bytes(8));

    $page = preg_replace('/[\x00-\x1f]/', '', (string)($_GET['p'] ?? '/'));
    $page = substr($page, 0, 120); if ($page === '' || $page[0] !== '/') $page = '/' . $page;

    $ref = 'Direct';
    $r = trim((string)($_GET['r'] ?? ''));
    if ($r !== '') {
        $h = strtolower((string)parse_url($r, PHP_URL_HOST));
        $h = preg_replace('/^(www|m|l)\./', '', $h);
        $own = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
        if ($h !== '' && $h !== $own) $ref = substr($h, 0, 80);
    }

    [$dev, $br, $os] = parseUA($ua);
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    $iph = substr(sha1(DB_KEY . $ip), 0, 8);   // raw IP save nahi hota

    try {
        $pdo = db();
        $pdo->beginTransaction();
        $st = $pdo->prepare('SELECT last_seen FROM visitors WHERE vid=?'); $st->execute([$vid]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            $isNew = 1; $newSession = 1;
            $pdo->prepare('INSERT INTO visitors (vid,first_seen,last_seen,visits,pageviews,device,browser,os,ref) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([$vid, $now, $now, 1, 1, $dev, $br, $os, $ref]);
        } else {
            $isNew = 0; $newSession = ($now - (int)$row['last_seen'] > SESSION_GAP) ? 1 : 0;
            $pdo->prepare('UPDATE visitors SET last_seen=?, visits=visits+?, pageviews=pageviews+1 WHERE vid=?')->execute([$now, $newSession, $vid]);
        }
        $pdo->prepare('INSERT INTO hits (ts,day,hour,vid,is_new,new_session,page,ref,device,browser,os,iph) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([$now, $day, $hour, $vid, $isNew, $newSession, $page, $ref, $dev, $br, $os, $iph]);
        $pdo->commit();
        if (mt_rand(1, 300) === 1) $pdo->prepare('DELETE FROM hits WHERE ts < ?')->execute([$now - KEEP_DAYS * 86400]);
    } catch (Throwable $ex) { return; }

    setcookie('dp_vid', $vid, ['expires' => $now + 63072000, 'path' => '/', 'secure' => isHttps(), 'httponly' => true, 'samesite' => 'Lax']);
}

