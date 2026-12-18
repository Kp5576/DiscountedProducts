<?php // includes/sidebar.php - menu + (page ka TOC) + quick selectors (sab index par le jaate hain)
$cur = $page['path'] ?? '';
$GUIDES = ['/discounted-products', '/amazon-discounted-products', '/developer-api', '/privacy-policy'];   // ye links sidebar ke sabse last me aate hain
?>
<aside class="side" id="side" aria-label="Menu and filters">
  <div class="dr-h"><b>Menu &amp; Filters</b><button class="dr-x" id="drx" aria-label="Close menu">✕</button></div>
  <div class="sec">Browse</div>
<?php foreach ($NAV as [$label, $href, $icon]): if (in_array($href, $GUIDES, true)) continue; ?>
  <a class="sb<?= $href === $cur ? ' on' : '' ?>" href="<?= e($href) ?>"><i class="fa-solid <?= e($icon) ?>"></i><span class="t"><?= e($label) ?></span></a>
<?php endforeach; ?>
<?php if (!empty($toc)): ?>
  <div class="sec">📑 On this page</div>
<?php foreach ($toc as [$id, $label]): ?>
  <a class="sb toc" href="#<?= e($id) ?>"><span class="t"><?= e($label) ?></span></a>
<?php endforeach; endif; ?>
  <div class="sec">⚡ Quick Selectors</div>
<?php foreach ($QUICK as [$label, $href]): ?>
  <a class="sb" href="<?= e($href) ?>"><span class="t"><?= e($label) ?></span></a>
<?php endforeach; ?>
  <div class="sec">📚 Categories</div>
<?php foreach ($CATS as $c): ?>
  <a class="sb" href="/?grp=<?= urlencode($c) ?>"><span class="t"><?= e($c) ?></span></a>
<?php endforeach; ?>
  <div class="sec">📖 Guides</div>
<?php foreach ($NAV as [$label, $href, $icon]): if (!in_array($href, $GUIDES, true)) continue; ?>
  <a class="sb<?= $href === $cur ? ' on' : '' ?>" href="<?= e($href) ?>"><i class="fa-solid <?= e($icon) ?>"></i><span class="t"><?= e($label) ?></span></a>
<?php endforeach; ?>
</aside>
