<?php
// includes/head.php - SEO tags (title, description, canonical, OG, Twitter, JSON-LD)
// Page me pehle ye variables set karo: $page = [title, desc, path, image, (robots), (type)], $faq (optional), $crumbs (optional)
$canon  = abs_url($page['path'] === '/' ? '/' : $page['path']);
$image  = abs_url($page['image'] ?? SITE_OG);
$robots = $page['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
$crumbs = $crumbs ?? [['Home', '/'], [$page['h1'] ?? $page['title'], $page['path']]];
$graph = [
  ['@type' => 'Organization', '@id' => SITE_URL . '/#org', 'name' => SITE_NAME, 'url' => SITE_URL . '/', 'logo' => ['@type' => 'ImageObject', 'url' => abs_url(SITE_LOGO)]],
  ['@type' => 'WebSite', '@id' => SITE_URL . '/#website', 'url' => SITE_URL . '/', 'name' => SITE_NAME, 'inLanguage' => 'en-IN', 'publisher' => ['@id' => SITE_URL . '/#org'],
   'potentialAction' => ['@type' => 'SearchAction', 'target' => SITE_URL . '/?q={search_term_string}', 'query-input' => 'required name=search_term_string']],
  ['@type' => $page['type'] ?? 'WebPage', '@id' => $canon . '#page', 'url' => $canon, 'name' => $page['title'], 'description' => $page['desc'], 'inLanguage' => 'en-IN',
   'isPartOf' => ['@id' => SITE_URL . '/#website'], 'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $image],
   'dateModified' => $page['modified'] ?? date('Y-m-d')],
];
$items = [];
foreach ($crumbs as $i => [$n, $p]) $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $n, 'item' => abs_url($p)];
$graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
if (!empty($faq)) {
    $qa = [];
    foreach ($faq as [$q, $a]) $qa[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($a))]];
    $graph[] = ['@type' => 'FAQPage', 'mainEntity' => $qa];
}
$ld = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['desc']) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<?php if (!empty($page['keywords'])): ?><meta name="keywords" content="<?= e($page['keywords']) ?>">
<?php endif; ?>
<link rel="canonical" href="<?= e($canon) ?>">
<link rel="alternate" hreflang="en-IN" href="<?= e($canon) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($canon) ?>">
<meta name="theme-color" content="#0e2a30">
<meta name="color-scheme" content="light">
<meta name="author" content="<?= e(SITE_NAME) ?>">
<meta name="referrer" content="strict-origin-when-cross-origin">
<meta http-equiv="Permissions-Policy" content="geolocation=(), microphone=(), camera=()">
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32.png">
<link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<meta property="og:type" content="<?= !empty($page['type']) && $page['type'] === 'Article' ? 'article' : 'website' ?>">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['desc']) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e($image) ?>">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e($page['image_alt'] ?? SITE_NAME) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($page['title']) ?>">
<meta name="twitter:description" content="<?= e($page['desc']) ?>">
<meta name="twitter:image" content="<?= e($image) ?>">
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>
<link rel="stylesheet" href="/assets/site.css?v=<?= ASSET_V ?>">
<link rel="stylesheet" href="/assets/theme.css?v=<?= ASSET_V ?>">
<script>document.documentElement.className+=' js';</script>
<script type="application/ld+json"><?= $ld ?></script>
<script>
// Popup / popunder block (ad script se pehle). Banner ads dikhte rahenge, naya window nahi khulega.
(function(){ try { window.open = function(){ return null; }; } catch (e) {} })();
(function(){var u='/visit.php?t=1&p='+encodeURIComponent(location.pathname+location.search)+'&r='+encodeURIComponent(document.referrer);if(navigator.sendBeacon){navigator.sendBeacon(u)}else{fetch(u,{keepalive:true})}})();
</script>
<script async src="<?= e(AD_SCRIPT) ?>" data-admpid="<?= e(AD_PID) ?>"></script>
</head>
