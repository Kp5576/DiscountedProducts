<?php
// File: amazon_updater.php
// (Anti-Bot Delays + OG Tags + Deduplication + EMOJI FIX + PROS/CONS FIX)
// + ROLLING UPDATE: har run me sabse purani deals refresh hoti hain, cron se baar-baar chalao
//   to saari deals dheere-dheere (Amazon block hue bina) update hoti rehti hain.
// + Block detect -> auto cooldown | Time budget | Lock | Atomic JSON save | Last-run log

// SMART HIT-TRIGGER: syncAmazonDeals() ko aap jahan bhi (table query / page hit par) call kar rahe ho
// wahin rehne do - koi cron ya extra line nahi chahiye.
//  - Har hit par ye sirf ek chhota time-check karta hai (60 sec me max 1 run), baaki hits turant return.
//  - Run hone par visitor ka page pehle poora bhej diya jata hai, phir peeche updater chalta hai.
//  - Ek run me 10-12 deals, rolling (sabse purani pehle), Amazon block par auto cooldown.

function cleanScrapedText($str) {
    $str = preg_replace('/[\r\n\t]+/', ' ', $str ?? '');
    return trim(preg_replace('/\s+/u', ' ', strip_tags($str)));
}

function extractNumber($str) {
    $clean = preg_replace('/[^0-9.]/', '', $str);
    $parts = explode('.', $clean);
    return (int)($parts[0] ?: 0);
}

// Duplicate hatakar one.json ko safely (temp file -> rename) save karta hai
function saveDealsJson($existingData, $json_file) {
    krsort($existingData);
    $finalDeals = [];
    $seenUrls = [];
    $seenAsins = [];

    foreach ($existingData as $d) {
        $dealUrl  = trim($d['url'] ?? '');
        $dealAsin = trim($d['meta']['basic']['asin'] ?? '');

        if (($dealUrl && isset($seenUrls[$dealUrl])) || ($dealAsin && isset($seenAsins[$dealAsin]))) {
            continue; // duplicate
        }
        if ($dealUrl)  $seenUrls[$dealUrl] = true;
        if ($dealAsin) $seenAsins[$dealAsin] = true;
        $finalDeals[] = $d;
    }

    $json = json_encode([
        'status' => 'success',
        'total'  => count($finalDeals),
        'deals'  => $finalDeals
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    if ($json === false) return false;

    $tmp = $json_file . '.tmp';
    if (file_put_contents($tmp, $json, LOCK_EX) === false) return false;
    return @rename($tmp, $json_file);
}

// ---- Ye har hit par call hota hai: sirf gate + shutdown me asli kaam ----
// $force = true: tick gate (180s) ko chhod kar turant chalao - get.php me har nayi deal insert par aise hi call hota hai.
// $priorityId = abhi insert hui deal ki id (sabse pehle scrape hogi). $fpmOnly = true: sirf tab chalao jab visitor ko free kiya ja sake.
function syncAmazonDeals($force = false, $priorityId = 0, $fpmOnly = false) {
    static $scheduled = false;
    if ($scheduled) return true;           // ek request me ek hi baar
    if ($fpmOnly && !function_exists('fastcgi_finish_request')) return true;

    $interval = 180;                       // kam se kam itne second baad hi agla run (180s me 30 deals = ~10 deals/min, Amazon block se bachne ke liye)
    $stamp = __DIR__ . '/amazon_updater.tick';
    $fp = @fopen($stamp, 'c+');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX | LOCK_NB)) { fclose($fp); return true; }   // koi aur hit check kar raha hai
    $last = (int)trim((string)stream_get_contents($fp));
    if (!$force && time() - $last < $interval) { flock($fp, LOCK_UN); fclose($fp); return true; }
    ftruncate($fp, 0); rewind($fp); fwrite($fp, (string)time()); fflush($fp);
    flock($fp, LOCK_UN); fclose($fp);

    $scheduled = true;
    register_shutdown_function(function () use ($priorityId) {
        ignore_user_abort(true);           // visitor tab band kare tab bhi chale
        $fpm = function_exists('fastcgi_finish_request');
        if ($fpm) {
            fastcgi_finish_request();      // visitor ko abhi free kar do
        } else {
            while (ob_get_level() > 0) { @ob_end_flush(); }
            flush();
        }
        try {
            runAmazonSync($fpm ? 220 : 12, (int)$priorityId); // FPM me poora time (30 deals), warna chhota batch (visitor ka spinner na ruke)
        } catch (Throwable $e) {
            @file_put_contents(__DIR__ . '/amazon_updater.log', date('Y-m-d H:i:s') . ' | ERROR ' . $e->getMessage() . "\n");
        }
    });
    return true;
}

// ---- Asli updater ----
function runAmazonSync($time_budget = 220, $priorityId = 0, $again = false) {
    @set_time_limit(0);
    @ini_set('memory_limit', '256M');

    if (!defined('AMAZON_PROXY') && is_file(__DIR__ . '/includes/secrets.php')) { @include_once __DIR__ . '/includes/secrets.php'; }
    $host = 'sql111.ezyro.com';
    $user = 'ezyro_42956086';
    $pass = 'Ksp@5576';
    $dbname = 'ezyro_42956086_dp';
    $json_file = __DIR__ . '/api.json';

    // ===== SETTINGS =====
    $max_scrape   = 30;     // ek run me max deals (30 = ~3-4 min ka run; zyada karoge to Amazon block ka risk badhta hai)
    $min_delay    = 3;      // do deals ke beech random delay (seconds)
    $max_delay    = 7;
    $curl_timeout = 15;     // ek Amazon page ka max wait
    $refresh_after = 6*3600; // ek deal dobara tabhi update hogi jab itna time ho chuka ho (6 ghante)
    $retry_after   = 1800;   // fail hui deal 30 min baad hi retry hogi
    $block_cooldown = 1800;  // pehli baar block: 30 min. Lagataar block par badhta hai: 1h, 2h, 4h, 6h (max) - Amazon ko baar-baar chhedne se ban lamba hota hai
    // ====================

    mysqli_report(MYSQLI_REPORT_OFF);   // DB error par exception nahi, bas silently return
    $startTime = microtime(true);
    $cooldownFile = __DIR__ . '/amazon_updater.cooldown';
    $logFile = __DIR__ . '/amazon_updater.log';

    // Block cooldown chal raha hai to Amazon ko hit mat karo - lekin nayi deals ko website par zaroor dikhao (placeholder)
    $cooling = file_exists($cooldownFile) && time() < (int)@file_get_contents($cooldownFile);
    $blockCountFile = __DIR__ . '/amazon_updater.blocks';
    $blockCount = (int)@file_get_contents($blockCountFile);

    // Lock: agar pichla run abhi chal raha hai to dusra start nahi hoga
    $lock = @fopen(__DIR__ . '/amazon_updater.lock', 'c');
    $pendingFile = __DIR__ . '/amazon_updater.pending';
    if ($lock && !flock($lock, LOCK_EX | LOCK_NB)) {
        if ($priorityId) @file_put_contents($pendingFile, (string)$priorityId);   // run chal raha hai: khatam hote hi ye deal uthayega
        return true;
    }

    $existingData = [];

    if (file_exists($json_file)) {
        $raw = @json_decode(file_get_contents($json_file), true);
        if (!empty($raw['deals'])) {
            foreach ($raw['deals'] as $d) {
                $existingData[$d['id']] = $d;
            }
        }
    }

    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) return false;
    $conn->set_charset("utf8mb4");

    $sql = "SELECT id, description, url FROM deals WHERE url IS NOT NULL AND url != '' ORDER BY id ASC";   // pehle insert hui deal (chhoti id) pehle
    $result = $conn->query($sql);

    $dbDeals = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $dbDeals[(int)$row['id']] = $row;
        }
    }
    $conn->close();

    $queue = [];
    $queued = [];

    // Abhi insert hui deal (get.php se) sabse pehle
    if ($priorityId && isset($dbDeals[$priorityId]) && !isset($queued[$priorityId])) {
        $queue[] = $dbDeals[$priorityId];
        $queued[$priorityId] = true;
    }

    // ===== QUEUE ka order =====
    // $dbDeals deals table ki id ke hisaab se ASC hai: jo deal pehle table me insert hui wo pehle, phir aage badhte jao.
    // 1) Jo deals table me hain par api.json me abhi hain hi nahi (chhoti id pehle)
    foreach ($dbDeals as $id => $row) {
        if (!isset($existingData[$id]) && !isset($queued[$id])) {
            $queue[] = $row;
            $queued[$id] = true;
            if (count($queue) >= ($cooling ? 60 : $max_scrape)) break;
        }
    }

    // 2) Jo api.json me placeholder hain par abhi scrape nahi hui (price/data baaki) - yahan bhi chhoti id pehle
    if (!$cooling && count($queue) < $max_scrape) {
        $pend = [];
        $nowp = time();
        foreach ($existingData as $id => $d) {
            if (!isset($dbDeals[$id]) || isset($queued[$id])) continue;
            if ((int)($d['meta']['last_updated'] ?? 0) > 0) continue;                 // ye scrape ho chuki hai
            if (($nowp - (int)($d['meta']['last_attempt'] ?? 0)) < $retry_after) continue;   // abhi try ho chuki
            $pend[] = (int)$id;
        }
        sort($pend);                                                                   // chhoti id pehle
        foreach ($pend as $id) {
            $queue[] = $dbDeals[$id];
            $queued[$id] = true;
            if (count($queue) >= $max_scrape) break;
        }
    }

    // 3) api.json ki scrape ho chuki deals: sabse purani update wali (neeche se) pehle, bachi jagah me
    if (!$cooling && count($queue) < $max_scrape) {
        $sortKey = function($d) {
            $m = $d['meta'] ?? [];
            return max((int)($m['last_updated'] ?? 0), (int)($m['last_attempt'] ?? 0));
        };
        uasort($existingData, function($a, $b) use ($sortKey) {
            return $sortKey($a) <=> $sortKey($b);
        });

        $now = time();
        foreach ($existingData as $id => $d) {
            if (isset($dbDeals[$id]) && !isset($queued[$id])) {
                $m0 = $d['meta'] ?? [];
                $lu = (int)($m0['last_updated'] ?? 0);
                $la = (int)($m0['last_attempt'] ?? 0);
                if (($now - $lu) < $refresh_after) continue;   // abhi fresh hai
                if (($now - $la) < $retry_after) continue;     // abhi try ho chuki
                $queue[] = $dbDeals[$id];
                $queued[$id] = true;
                if (count($queue) >= $max_scrape) break;
            }
        }
    }

    if (empty($queue)) { if ($lock) { flock($lock, LOCK_UN); fclose($lock); } return true; }

    // Cooldown chal raha hai: Amazon hit nahi, bas nayi deals ko placeholder (title + image) ke saath website par daalo
    if ($cooling) {
        foreach ($queue as $item) {
            $id = (int)$item['id']; $url = trim($item['url']);
            $asin = preg_match('/(?:dp|gp\/product|product|asin)\/(?:[^\/]+\/)?([A-Z0-9]{10})/i', $url, $m) ? strtoupper($m[1]) : '';
            $desc = trim(strip_tags($item['description']));
            $existingData[$id] = [
                'id' => $id, 'url' => $url, 'db_description' => $desc,
                'meta' => [
                    'last_updated' => 0, 'added_at' => time(), 'last_attempt' => time(),
                    'basic' => ['asin' => $asin, 'title' => $desc],
                    'images' => ['main_image' => $asin ? "https://m.media-amazon.com/images/P/{$asin}.01._AC_SL600_.jpg" : ''],
                    'pricing' => [], 'rating' => [], 'badges' => [], 'customers_say' => []
                ]
            ];
        }
        saveDealsJson($existingData, $json_file);
        @file_put_contents($logFile, date('Y-m-d H:i:s') . " | COOLDOWN active | placeholders=" . count($queue) . " | total_json=" . count($existingData) . "\n", FILE_APPEND);
        if ($lock) { flock($lock, LOCK_UN); fclose($lock); }
        return true;
    }

    $userAgents = [
        'Mozilla/5.0 (iPhone; CPU iPhone OS 17_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Mobile/15E148 Safari/604.1',
        'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:125.0) Gecko/20100101 Firefox/125.0'
    ];

    $headers = [
        'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8',
        'Accept-Language: en-IN,en-US;q=0.9,en;q=0.8',
        'Cache-Control: no-cache',
        'Connection: keep-alive',
        'Sec-Ch-Ua: "Chromium";v="124", "Google Chrome";v="124"',
        'Sec-Ch-Ua-Mobile: ?0',
        'Sec-Ch-Ua-Platform: "Windows"',
        'Sec-Fetch-Dest: document',
        'Sec-Fetch-Mode: navigate',
        'Sec-Fetch-Site: cross-site',
        'Referer: https://www.google.com/',
        'Sec-Fetch-User: ?1',
        'Upgrade-Insecure-Requests: 1'
    ];

    $processed = 0;
    $total_in_queue = count($queue);
    $cookieFile = __DIR__ . "/amazon_cookies.txt";
    $blocked = 0;
    $curlFails = 0;
    $reasons = [];

    foreach ($queue as $index => $item) {

        // Time budget khatam -> bacha hua kaam agle run me hoga
        if ((microtime(true) - $startTime) > $time_budget) break;

        $id = (int)$item['id'];
        $url = trim($item['url']);

        $randomUA = $userAgents[array_rand($userAgents)];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_TIMEOUT => $curl_timeout,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_ENCODING => 'gzip, deflate, br',
            CURLOPT_USERAGENT => $randomUA,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_COOKIEJAR => $cookieFile,
            CURLOPT_COOKIEFILE => $cookieFile
        ] + (defined('AMAZON_PROXY') && AMAZON_PROXY ? [CURLOPT_PROXY => AMAZON_PROXY] : []));
        $html = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);
        $noData = false; $isBlocked = false; $isDead = false;

        $asin = preg_match('/(?:dp|gp\/product|product|asin)\/(?:[^\/]+\/)?([A-Z0-9]{10})/i', $url, $m) ? strtoupper($m[1]) : '';
        $desc = trim(strip_tags($item['description']));
        $currentTime = time();

        $scraped = false;

        if (!$html) {
            $curlFails++;
            $reasons[] = "#$id:curl(" . ($curlErr ?: 'empty') . ",http$httpCode)";
        }

        if ($html) {
            $html = preg_replace('@<script[^>]*?>.*?</script>@si', '', $html);
            $html = preg_replace('@<style[^>]*?>.*?</style>@si', '', $html);

            if (function_exists('mb_encode_numericentity')) {
                $html = mb_encode_numericentity($html, [0x80, 0x10FFFF, 0, 0x1FFFFF], 'UTF-8');
            }

            libxml_use_internal_errors(true);
            $doc = new DOMDocument();
            @$doc->loadHTML($html);
            $x = new DOMXPath($doc);

            $title = trim($x->evaluate("string(//*[@id='productTitle'])"));
            $ogTitle = trim($x->evaluate("string(//*[@property='og:title']/@content)"));

            if ($ogTitle) {
                $ogTitle = preg_replace('/^Amazon\.in:\s*Buy\s*/i', '', $ogTitle);
                $ogTitle = preg_replace('/\s+Online at Low Prices.*/i', '', $ogTitle);
                $ogTitle = preg_replace('/\|.*/', '', $ogTitle);
                $ogTitle = trim($ogTitle);
            }

            // Captcha / block page check: na productTitle, na og:title => data valid nahi
            $captcha = preg_match('/Robot Check|Enter the characters you see|Type the characters|not a robot|validateCaptcha|api-services-support@amazon/i', $html);
            $noData  = (!$title && !$ogTitle);
            // Asli block: 429/503/403 ya captcha. 404 / khali page = dead link hai, block nahi (warna 2 dead link se cooldown lag jata tha)
            $isBlocked = in_array($httpCode, [429, 503, 403], true) || $captcha;
            if ($noData && !$isBlocked) { $isDead = true; }
            $reasons[] = "#$id:" . ($scraped0 = ($isBlocked ? "blocked(http$httpCode)" : ($noData ? "notitle(http$httpCode)" : 'ok')));

            if (!$isBlocked && !$noData) {
                $scraped = true;

                if (strlen($title) < 15 || preg_match('/^(deal|loot|offer|[0-9]+)$/i', $title)) {
                    $title = $ogTitle ?: $title;
                }
                if (!$title) $title = $ogTitle ?: $desc;

                $brand = trim($x->evaluate("string(//*[@id='bylineInfo'])"));
                $category = trim($x->evaluate("string(//*[@id='wayfinding-breadcrumbs_feature_div'])"));
                $category = preg_replace('/\s+›\s+/', ' > ', preg_replace('/[\r\n\t]+/', ' ', $category));

                $price = trim($x->evaluate("string(//*[@class='a-price']//span[@aria-hidden='true'])"));
                if (!$price) {
                    $price_symbol = trim($x->evaluate("string(//*[@class='a-price-symbol'])"));
                    $price_whole = trim($x->evaluate("string(//*[@class='a-price-whole'])"));
                    $price = $price_whole ? $price_symbol . $price_whole : '';
                }
                $priceVal = extractNumber($price);

                $mrp = trim($x->evaluate("string(//*[@class='a-text-price']//span[@aria-hidden='true'])"));
                if (!$mrp) $mrp = trim($x->evaluate("string(//span[@data-a-strike='true']//span[@aria-hidden='true'])"));
                if (!$mrp) $mrp = trim($x->evaluate("string(//*[@class='a-text-price'])"));
                $mrpVal = extractNumber($mrp);

                $youSave = '';
                if ($mrpVal > $priceVal && $priceVal > 0) {
                    $youSave = '₹' . number_format($mrpVal - $priceVal);
                }

                $discount = trim($x->evaluate("string(//*[contains(@class, 'savingsPercentage')])"));
                $discountVal = extractNumber($discount);
                if ($discountVal == 0 && $mrpVal > $priceVal && $priceVal > 0) {
                    $discountVal = (int)round((($mrpVal - $priceVal) / $mrpVal) * 100);
                    $discount = '-' . $discountVal . '%';
                }

                $coupon = trim($x->evaluate("string(//*[@id='couponBadgeRegularVpc'])"));
                if (!$coupon) $coupon = trim($x->evaluate("string(//*[@id='vpcButton']//label)"));
                if (!$coupon) $coupon = trim($x->evaluate("string(//*[contains(@class, 'promoPriceBlockMessage')])"));

                if (!$coupon) {
                    $cText = trim($x->evaluate("string(//*[contains(translate(text(), 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'apply') and contains(translate(text(), 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'coupon')])"));
                    if (preg_match('/Apply\s+.*?coupon/i', $cText, $matches)) {
                        $coupon = $matches[0];
                    }
                }
                $coupon = preg_replace('/[\r\n\t]+/', ' ', $coupon);
                $coupon = str_ireplace('Terms', '', $coupon);
                $coupon = trim($coupon);

                $ogImage = trim($x->evaluate("string(//*[@property='og:image']/@content)"));
                if (!$ogImage) $ogImage = trim($x->evaluate("string(//*[@name='twitter:image']/@content)"));

                $mainImg = trim($x->evaluate("string(//*[@id='landingImage']/@src)"));
                if (!$mainImg) $mainImg = trim($x->evaluate("string(//*[@id='landingImage']/@data-old-hires)"));
                if (!$mainImg) $mainImg = trim($x->evaluate("string(//*[@id='imgBlkFront']/@src)"));
                if (!$mainImg && preg_match('/"large":"([^"]+)"/', $html, $m)) $mainImg = $m[1];
                if (!$mainImg) $mainImg = $ogImage;
                if (!$mainImg && $asin) $mainImg = "https://m.media-amazon.com/images/P/{$asin}.01._AC_SL600_.jpg";

                $ratingText = trim($x->evaluate("string(//*[@id='acrPopover']/@title)"));
                $ratingVal = (float)preg_replace('/[^0-9.]/', '', $ratingText);
                $ratingCountText = trim($x->evaluate("string(//*[@id='acrCustomerReviewText'])"));
                $bought = trim($x->evaluate("string(//*[@id='social-proofing-faceout-title-tk_bought'])"));

                $isChoice = (bool)preg_match('/Amazon\'s Choice/i', $html);
                $isLtd = (bool)preg_match('/Limited time deal/i', $html);
                $isBs = (bool)preg_match('/Best Seller/i', $html);
                $hasBankOffer = (bool)preg_match('/Bank Offer/i', $html);
                $hasEmi = (bool)preg_match('/EMI/i', $html);
                $delivery = trim($x->evaluate("string(//*[@id='mir-layout-DELIVERY_BLOCK-slot-PRIMARY_DELIVERY_MESSAGE_LARGE'])"));
                $delivery = preg_replace('/[\r\n\t]+/', ' ', $delivery);
                $delivery = trim(preg_replace('/\s+/u', ' ', $delivery));
                $isPrime = (bool)preg_match('/prime-logo/i', $html);

                $stock = trim($x->evaluate("string(//*[@id='availability']//span[1])"));
                if (!$stock) $stock = trim($x->evaluate("string(//*[@id='availability'])"));
                if (strlen($stock) > 50 && preg_match('/(In stock|Currently unavailable|Only [0-9]+ left in stock)/i', $stock, $m)) {
                    $stock = $m[1];
                }

                // ==========================================
                // PROS & CONS (AI Summary Catch)
                // ==========================================
                $prosList = [];
                $consList = [];
                $tagsNodes = $x->query("//*[contains(@class, 'cr-lighthouse-term')]");
                if ($tagsNodes->length > 0) {
                    foreach ($tagsNodes as $node) {
                        $tagText = trim($node->textContent);
                        if ($tagText && stripos($tagText, 'mixed') === false && stripos($tagText, 'poor') === false) {
                            $prosList[] = $tagText;
                        } else {
                            $consList[] = str_ireplace('mixed', '', $tagText);
                        }
                    }
                    $pros = !empty($prosList) ? implode(', ', $prosList) : '';
                    $cons = !empty($consList) ? implode(', ', $consList) : '';
                } else {
                    $summary = trim($x->evaluate("string(//*[@id='product-summary'] | //*[@id='cr-dp-summary-content'])"));
                    $summary = preg_replace('/[\r\n\t]+/', ' ', $summary);
                    $pros = preg_match('/Customers like the(.*?)They mention/is', $summary, $m) ? trim($m[1]) : '';
                    $cons = preg_match('/Customers dislike the(.*?)$/is', $summary, $m) ? trim($m[1]) : '';
                }
                // ==========================================

                $existingData[$id] = [
                    'id' => $id, 'url' => $url, 'db_description' => $desc,
                    'meta' => [
                        'last_updated' => $currentTime,
                        'last_attempt' => $currentTime,
                        'basic' => ['asin' => $asin, 'title' => $title, 'brand' => $brand, 'category' => $category, 'final_url' => $url],
                        'images' => ['main_image' => $mainImg],
                        'pricing' => [
                            'price' => $price, 'price_value' => $priceVal,
                            'mrp' => $mrp, 'mrp_value' => $mrpVal,
                            'discount' => $discount, 'discount_value' => $discountVal,
                            'you_save' => $youSave, 'coupon' => $coupon
                        ],
                        'rating' => ['rating_text' => $ratingText, 'rating_value' => $ratingVal, 'ratings_count_text' => $ratingCountText, 'bought_past_month' => $bought],
                        'badges' => ['amazon_choice' => $isChoice, 'limited_time_deal' => $isLtd, 'best_seller' => $isBs],
                        'offers' => ['has_bank_offer' => $hasBankOffer, 'has_emi' => $hasEmi],
                        'delivery' => ['delivery' => $delivery, 'is_prime' => $isPrime],
                        'availability' => ['stock' => $stock],
                        'customers_say' => ['pros' => trim($pros, ', '), 'cons' => trim($cons, ', ')]
                    ]
                ];
                $processed++;
            }
        }

        // Amazon tak pahunch hi nahi rahe (curl error) 3 baar lagatar -> host network issue, ruk jao (block nahi)
        if ($curlFails >= 3 && $processed === 0 && !$scraped) { break; }

        // Block mila -> baki deals chhod do, cooldown lagao (IP ban se bachne ke liye)
        if (!$scraped && ($httpCode === 429 || $httpCode === 503 || (!empty($isBlocked)))) {
            $blocked++;
        }
        $isBlocked = false;

        // Fetch fail / block hua
        if (!$scraped) {
            if (isset($existingData[$id])) {
                // Purana data safe rakho, bas attempt time note karo (queue me phas na jaye)
                $existingData[$id]['meta']['last_attempt'] = $currentTime;
            } else {
                // Nayi deal: basic placeholder
                $existingData[$id] = [
                    'id' => $id, 'url' => $url, 'db_description' => $desc,
                    'meta' => [
                        'last_updated' => 0, 'added_at' => $currentTime, 'last_attempt' => $currentTime,
                        'basic' => ['asin' => $asin, 'title' => $desc],
                        'images' => ['main_image' => $asin ? "https://m.media-amazon.com/images/P/{$asin}.01._AC_SL600_.jpg" : ''],
                        'pricing' => [], 'rating' => [], 'badges' => [], 'customers_say' => []
                    ]
                ];
                $processed++;
            }
        }

        if ($scraped && $blockCount > 0) { $blockCount = 0; @unlink($blockCountFile); }   // ek bhi success = Amazon ne wapas rasta diya
        // Pichla run block hua tha to sirf 1 block par hi ruk jao (probe), warna 2 par
        if ($blocked >= ($blockCount > 0 ? 1 : 2)) {
            $blockCount++;
            $wait = $block_cooldown * min(pow(2, $blockCount - 1), 12);   // 30m, 1h, 2h, 4h, 6h (max)
            @file_put_contents($blockCountFile, (string)$blockCount);
            @file_put_contents($cooldownFile, time() + $wait);
            break;
        }

        // Har 5 deals par progress save (beech me timeout ho to kaam na jaye)
        if ($index === 0 || ($index + 1) % 5 === 0) {   // pehli deal turant save: nayi deal website par jaldi dikhe
            saveDealsJson($existingData, $json_file);
        }

        if ($index < $total_in_queue - 1) {
            sleep(rand($min_delay, $max_delay));
        }
    }

    if ($processed > 0 || count($existingData) > 0) {
        saveDealsJson($existingData, $json_file);
    }

    @file_put_contents($logFile, date('Y-m-d H:i:s') . " | queue=" . $total_in_queue . " | ok=" . $processed . " | blocked=" . $blocked . " | curlfail=" . $curlFails . " | total_json=" . count($existingData) . " | " . implode(' ', array_slice($reasons, 0, 12)) . "\n");

    if ($lock) { flock($lock, LOCK_UN); fclose($lock); }

    // Run ke dauran koi nayi deal insert hui thi? to ek baar aur turant chalao
    if (!$again && is_file($pendingFile)) {
        $pid = (int)@file_get_contents($pendingFile); @unlink($pendingFile);
        if ((microtime(true) - $startTime) < $time_budget) return runAmazonSync(max(30, $time_budget - (microtime(true) - $startTime)), $pid, true);
    }
    return true;
}
?>