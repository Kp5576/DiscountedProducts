<?php // includes/footer.php - content band + footer + scripts ?>
</main>
</div>
<a class="btt" href="#top">Back to top</a>
<footer class="sf">
  <div class="sf-in">
    <div class="sf-brand"><a class="sf-logo" href="/"><img src="<?= e(SITE_MARK) ?>" alt="" width="44" height="44" loading="lazy"><span><b><?= e(SITE_NAME) ?></b><small>Live Amazon deals &amp; loots, updated daily</small></span></a></div>
    <nav class="sf-links" aria-label="Footer">
<?php foreach ($FOOTER_LINKS as $fl): ?>
      <a href="<?= e($fl[1]) ?>"><?= e($fl[0]) ?></a>
<?php endforeach; ?>
    </nav>
    <div class="sf-soc">
<?php foreach ($SOCIAL as $so): if ($so[2] === '') continue; ?>
      <a href="<?= e($so[2]) ?>" target="_blank" rel="noopener nofollow" aria-label="<?= e($so[1]) ?>" title="<?= e($so[1]) ?>"><i class="fa-brands <?= e($so[0]) ?>"></i></a>
<?php endforeach; ?>
    </div>
  </div>
  <div class="sf-c">© <?= date('Y') ?> <?= e(parse_url(SITE_URL, PHP_URL_HOST)) ?> · As an Amazon Associate I earn from qualifying purchases. This is an independent website and is not owned by or affiliated with Amazon. Price and availability can change on Amazon.</div>
</footer>
<script src="/assets/site.js?v=<?= ASSET_V ?>" defer></script>
<?= $page_scripts ?? '' ?>
</body>
</html>
