<?php
// 404.php - page nahi mila (noindex)
http_response_code(404);
require __DIR__ . '/includes/config.php';
$page = ['title' => 'Page not found - Discounted Products', 'h1' => 'Page not found', 'desc' => 'The page you are looking for was not found. Browse today’s discounted products instead.', 'path' => '/404', 'robots' => 'noindex, follow'];
$toc = [];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="wrap">
  <header class="hero"><div class="hero-t">
    <h1>404 - Page not found</h1>
    <p>This page does not exist or was removed. Browse the latest deals or guides instead.</p>
    <a class="cta" href="/">🔥 Today’s deals</a><a class="cta ghost" href="/discounted-products">Discounted products guide</a>
  </div></header>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
