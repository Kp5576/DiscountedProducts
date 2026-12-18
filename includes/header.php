<?php // includes/header.php - body shuru + sticky header + layout open ?>
<body id="top">
<a class="skip" href="#content">Skip to main content</a>
<header class="hdr" role="banner"><div class="hdr-in">
  <button class="burger" id="burger" aria-label="Open menu" aria-controls="side" aria-expanded="false"><span class="bl" aria-hidden="true"><i></i><i></i><i></i></span></button>
  <a href="/" class="logo" aria-label="<?= e(SITE_NAME) ?> - Home"><img src="<?= e(SITE_MARK) ?>" alt="" width="38" height="38" fetchpriority="high" decoding="async"><span class="lw"><span><b>Discounted</b> Products</span><small>Live Amazon deals</small></span></a>
  <form class="search" action="/" method="get" role="search">
    <label class="sr" for="hq">Search deals</label>
    <input id="hq" type="search" name="q" placeholder="Search brands, products, category..." autocomplete="off">
    <button class="sbtn" type="submit" aria-label="Search"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21"/></svg></button>
  </form>
  <nav class="hnav" aria-label="Main">
    <a href="/amazon-deal-finder">Deal Finder</a>
    <a href="/discounted-products">Discounted Products</a>
    <a href="/amazon-discounted-products">Amazon Deals</a>
    <a href="/developer-api">API</a>
  </nav>
</div></header>
<div class="layout">
<div class="ov" id="ov"></div>
<?php require __DIR__ . '/sidebar.php'; ?>
<main class="content" id="content" tabindex="-1">
