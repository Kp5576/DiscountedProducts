<?php
// 500.php - error page (noindex)
http_response_code(500);
require __DIR__ . '/includes/config.php';
$page = ['title' => 'Something went wrong - Discounted Products', 'h1' => 'Something went wrong', 'desc' => 'The server had a problem. Please try again in a minute.', 'path' => '/500', 'robots' => 'noindex, nofollow'];
$toc = [];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="wrap"><header class="hero"><div class="hero-t"><h1>Something went wrong</h1><p>The server had a problem. Please try again in a minute.</p><a class="cta" href="/">Back to deals</a></div></header></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
