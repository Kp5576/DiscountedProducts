<?php
// 403.php - error page (noindex)
http_response_code(403);
require __DIR__ . '/includes/config.php';
$page = ['title' => 'Access denied - Discounted Products', 'h1' => 'Access denied', 'desc' => 'You do not have permission to open this page.', 'path' => '/403', 'robots' => 'noindex, nofollow'];
$toc = [];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="wrap"><header class="hero"><div class="hero-t"><h1>Access denied</h1><p>You do not have permission to open this page.</p><a class="cta" href="/">Back to deals</a></div></header></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
