<?php
/**
 * delete.php - api.json ki safai (amazon_updater.php ki tarah khud chalta rehta hai)
 *
 * Rules (sab upar ke const se badal sakte ho):
 *   1) Discount 30% se kam                      -> delete.
 *   2) Update ke baad discount 10% (ya zyada) gir gaya (sabse zyada dekhe gaye discount se) :
 *        bacha hua discount 40% se upar  -> delete NAHI
 *        bacha hua discount 40% se neeche -> delete
 *   3) Jis deal ka discount kabhi aaya hi nahi (data nahi mila) aur wo 20 din purani ho gayi -> delete.
 *      (Aur jo deal 20 din se bilkul update nahi hui, wo dead link maan kar delete.)
 * Delete MySQL `deals` table se bhi hota hai, warna amazon_updater use dobara api.json me daal deta.
 *
 * Kaise chalta hai: index.php aur get.php me cleanupDeals() call hai. Har ~30 minute me ek baar,
 * visitor ko roke bina (shutdown ke baad). Seedha /delete.php kholne par bhi chalta hai (wahi gate lagta hai).
 */

const DEL_MIN_DISCOUNT = 30;         // rule 1: is % se kam discount -> delete
const DEL_DROP_POINTS  = 10;         // rule 2: peak se itna (percentage point) gir jaye ...
const DEL_KEEP_ABOVE   = 40;         // rule 2: ... to bacha discount isse upar ho to rakho, neeche ho to delete
const DEL_MAX_AGE_DAYS = 20;         // rule 3: discount kabhi nahi aaya / update nahi hui, itne din purani -> delete
const DEL_INTERVAL     = 1800;       // do runs ke beech kam se kam itne second
const DEL_SAFETY_PCT   = 70;         // ek run me iske % se zyada deals hatne wali hon to ruk jao

function delLog($msg) { @file_put_contents(__DIR__ . '/delete.log', date('Y-m-d H:i:s') . ' | ' . $msg . "\n", FILE_APPEND | LOCK_EX); }

function delDiscount($d) {
    $p = $d['meta']['pricing'] ?? null;
    if (!is_array($p) || !$p) return null;                           // abhi scrape nahi hui
    if (!isset($p['price_value']) || !is_numeric($p['price_value'])) return null;   // adhoori scrape: price hi nahi aaya - isse mat judge karo
    $v = $p['discount_value'] ?? null;
    if (is_numeric($v) && $v > 0) return (float)$v;
    $price = $p['price_value'] ?? null; $mrp = $p['mrp_value'] ?? null;
    if (is_numeric($price) && is_numeric($mrp) && $mrp > 0 && $mrp > $price) return ($mrp - $price) / $mrp * 100;
    return 0.0;                                                      // discount dikh hi nahi raha
}

// Hit par gate lagata hai; asli kaam response bhejne ke baad.
function cleanupDeals() {
    static $scheduled = false;
    if ($scheduled) return true;
    $fp = @fopen(__DIR__ . '/delete.tick', 'c+');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX | LOCK_NB)) { fclose($fp); return true; }
    $last = (int)trim((string)stream_get_contents($fp));
    if (time() - $last < DEL_INTERVAL) { flock($fp, LOCK_UN); fclose($fp); return true; }
    ftruncate($fp, 0); rewind($fp); fwrite($fp, (string)time()); fflush($fp);
    flock($fp, LOCK_UN); fclose($fp);

    $scheduled = true;
    register_shutdown_function(function () {
        ignore_user_abort(true);
        if (function_exists('fastcgi_finish_request')) { fastcgi_finish_request(); }
        else { while (ob_get_level() > 0) { @ob_end_flush(); } flush(); }
        try { runDeleteCleanup(); } catch (Throwable $e) { delLog('ERROR ' . $e->getMessage()); }
    });
    return true;
}

// $opts: ['dry'=>true] = sirf batao, ['skip_db'=>true] = sirf test ke liye
function runDeleteCleanup($opts = []) {
    @set_time_limit(60);
    $json_file = __DIR__ . '/api.json';
    if (!is_file($json_file)) return ['status' => 'error', 'message' => 'api.json missing'];

    // amazon_updater ke saath takraav na ho: uska lock lo (wo chal raha ho to is baar skip)
    $lock = @fopen(__DIR__ . '/amazon_updater.lock', 'c');
    if ($lock && !flock($lock, LOCK_EX | LOCK_NB)) return ['status' => 'skipped', 'message' => 'updater running'];

    $raw = json_decode((string)file_get_contents($json_file), true);
    if (!is_array($raw) || empty($raw['deals']) || !is_array($raw['deals'])) { delLog('api.json invalid/empty - kuch nahi badla'); return ['status' => 'error', 'message' => 'api.json invalid']; }
    $deals = $raw['deals'];

    // seen: id => ['t' => pehli baar kab dikhi, 'peak' => ab tak ka sabse zyada discount]
    $seenFile = __DIR__ . '/deals_seen.dat';
    $seen = is_file($seenFile) ? (json_decode((string)file_get_contents($seenFile), true) ?: []) : [];
    $now = time(); $maxAge = DEL_MAX_AGE_DAYS * 86400;
    $kill = []; $why = ['low_discount' => 0, 'dropped' => 0, 'old' => 0];
    $ids = [];
    foreach ($deals as $d) {
        $id = (string)($d['id'] ?? ''); if ($id === '') continue;
        $ids[$id] = true;
        $s0 = $seen[$id] ?? null;
        if (!is_array($s0)) $s0 = ['t' => is_numeric($s0) ? (int)$s0 : $now, 'peak' => 0];   // purana format / nayi deal
        $lu    = (int)($d['meta']['last_updated'] ?? 0);
        $added = (int)($d['meta']['added_at'] ?? 0);
        $first = $added > 1000000000 ? min($added, (int)$s0['t']) : (int)$s0['t'];             // pehli baar kab aayi
        $disc  = delDiscount($d);                                                              // null = discount kabhi nikla hi nahi
        $peak  = (float)$s0['peak'];
        if ($disc !== null && $disc > $peak) { $s0['peak'] = round($disc, 1); }
        $seen[$id] = $s0;

        if ($disc !== null && $disc < DEL_MIN_DISCOUNT)                                  { $kill[$id] = 'low_discount'; }
        elseif ($disc !== null && ($peak - $disc) >= DEL_DROP_POINTS && $disc < DEL_KEEP_ABOVE) { $kill[$id] = 'dropped'; }
        elseif ($disc === null && ($now - $first) > $maxAge)                             { $kill[$id] = 'old'; }
        elseif ($disc !== null && $lu > 1000000000 && ($now - $lu) > $maxAge)            { $kill[$id] = 'old'; }   // 20 din se update hi nahi (dead link)
    }
    foreach ($kill as $id => $r) $why[$r]++;
    foreach (array_keys($seen) as $id) if (!isset($ids[$id])) unset($seen[$id]);   // seen list chhoti rakho
    @file_put_contents($seenFile, json_encode($seen), LOCK_EX);

    $res = ['status' => 'ok', 'total' => count($deals), 'to_delete' => count($kill), 'reasons' => $why, 'deleted' => 0];
    if (!$kill || !empty($opts['dry'])) return $res;

    // safety: ek saath bahut zyada deals hat rahi hon to rukein (jaise scrape block hone par)
    if (count($deals) > 20 && count($kill) / count($deals) * 100 > DEL_SAFETY_PCT) {
        delLog('RUK GAYA: ' . count($kill) . '/' . count($deals) . ' delete hone wali thi - safety limit'); $res['status'] = 'aborted'; return $res;
    }

    // 1) MySQL se delete (pehle), taaki updater inhe wapas na laaye
    if (empty($opts['skip_db'])) {
        if (!defined('DB_HOST')) @require_once __DIR__ . '/includes/secrets.php';
        if (!defined('DB_HOST')) { delLog('DB config nahi mila - skip'); $res['status'] = 'skipped'; return $res; }
        mysqli_report(MYSQLI_REPORT_OFF);
        $c = mysqli_init(); $c->options(MYSQLI_OPT_CONNECT_TIMEOUT, 6);
        if (!@$c->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME)) { delLog('DB connect fail: ' . $c->connect_error . ' - JSON bhi nahi badla'); $res['status'] = 'skipped'; return $res; }
        $idl = implode(',', array_map('intval', array_keys($kill)));
        if (!$c->query("DELETE FROM deals WHERE id IN ($idl)")) { delLog('DB delete fail: ' . $c->error . ' - JSON bhi nahi badla'); $c->close(); $res['status'] = 'skipped'; return $res; }
        $c->close();
    }

    // 2) api.json se delete (atomic save, purani copy .bak me)
    $keep = [];
    foreach ($deals as $d) { if (!isset($kill[(string)($d['id'] ?? '')])) $keep[] = $d; }
    $json = json_encode(['status' => 'success', 'total' => count($keep), 'deals' => $keep], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) { delLog('json_encode fail'); return ['status' => 'error']; }
    @copy($json_file, $json_file . '.bak');
    $tmp = $json_file . '.tmp';
    if (file_put_contents($tmp, $json, LOCK_EX) === false || !@rename($tmp, $json_file)) { delLog('api.json save fail'); return ['status' => 'error']; }
    $res['deleted'] = count($kill); $res['total'] = count($keep);
    delLog('deleted ' . count($kill) . ' ' . json_encode($why) . ' | bache ' . count($keep));
    return $res;
}

// Seedha /delete.php khola gaya: gate ke saath chalao aur result dikhao (kuch private nahi dikhta)
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    header('Content-Type: application/json; charset=UTF-8'); header('X-Robots-Tag: noindex'); header('Cache-Control: no-store');
    $g = @fopen(__DIR__ . '/delete.tick', 'c+'); $ok = false;
    if ($g && flock($g, LOCK_EX | LOCK_NB)) {
        $last = (int)trim((string)stream_get_contents($g));
        if (time() - $last >= 60) { ftruncate($g, 0); rewind($g); fwrite($g, (string)time()); $ok = true; }
        flock($g, LOCK_UN);
    }
    echo json_encode($ok ? runDeleteCleanup() : ['status' => 'skipped', 'message' => 'abhi abhi chala tha, 1 minute baad try karo']);
}
