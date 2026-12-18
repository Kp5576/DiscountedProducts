<?php
// privacy-policy.php - Privacy Policy & Affiliate Disclosure (includes se header/sidebar/footer)
require __DIR__ . '/includes/config.php';
$page = [
  'title'     => 'Privacy Policy & Amazon Affiliate Disclosure - Discounted Products',
  'h1'        => 'Privacy Policy',
  'desc'      => 'Privacy policy and Amazon Associates disclosure: how deals update daily, what data we collect, cookies, ads and your choices.',
  'path'      => '/privacy-policy',
  'image'     => '/images/banner-live-deals.png',
  'image_alt' => 'Discounted Products privacy policy',
  'modified'  => '2026-11-18',
];
$crumbs = [['Home', '/'], ['Privacy Policy', '/privacy-policy']];
$toc = [['affiliate', 'Amazon affiliate disclosure'], ['only-amazon', 'Only Amazon products'], ['updates', 'Daily updates'], ['features', 'User-friendly features'], ['data', 'Data & cookies'], ['accuracy', 'Accuracy'], ['contact', 'Changes & contact']];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="wrap">
  <nav class="bc" aria-label="Breadcrumb"><a href="/">Home</a> › <span>Privacy Policy</span></nav>
  <header class="hero rv"><div class="hero-t">
    <h1>🔒 Privacy Policy &amp; Affiliate Disclosure</h1>
    <p><?= e(SITE_NAME) ?> (<?= e(parse_url(SITE_URL, PHP_URL_HOST)) ?>) is a deals website that shows discounted Amazon India products in one place. This page explains in simple words how we work and how your data is handled.</p>
    <div class="meta"><span class="pill">Last updated: 18 November 2026</span></div>
  </div></header>

  <div class="adbox"><div data-banner-id="<?= AD_BANNER_TOP ?>"></div></div>

  <article class="prose">
    <section id="affiliate" class="rv">
      <h2>🛒 Amazon Associates (affiliate) disclosure</h2>
      <p>We are a participant in the <strong>Amazon Associates Program</strong>, an affiliate advertising program that lets website owners earn fees by linking to Amazon and its affiliated sites. When you buy through our links, we may earn a commission from qualifying purchases. <strong>The price you pay does not change.</strong> This commission helps pay for the servers and the work needed to keep the deals fresh.</p>
      <div class="note warn"><strong>As an Amazon Associate I earn from qualifying purchases.</strong></div>
      <p>This is an independent website. It is not owned by, operated by or officially endorsed by Amazon. Amazon and its logos are trademarks of Amazon.com, Inc. or its affiliates.</p>
    </section>
    <section id="only-amazon" class="rv">
      <h2>📦 Only Amazon products</h2>
      <p>All products shown here are taken from Amazon India. We do not sell any product, hold stock, or take payment. When you click “View on Amazon”, you go to Amazon’s website or app, where the order, payment, delivery, return and refund are handled under Amazon’s own policies.</p>
    </section>
    <section id="updates" class="rv">
      <h2>🔄 How deals are updated every day</h2>
      <ul>
        <li><strong>New deals:</strong> an automatic updater finds discounted products and adds them to the top of the list.</li>
        <li><strong>Refresh:</strong> existing products are re-checked in turns, so price, discount, rating, delivery and offers stay close to Amazon.</li>
        <li><strong>Today’s Deals:</strong> items verified in the last 24 hours with a strong discount are highlighted.</li>
        <li><strong>Gentle on Amazon:</strong> products are checked in small batches with pauses between requests.</li>
      </ul>
      <p>Read more in our guides: <a href="/discounted-products">Discounted Products</a> and <a href="/amazon-discounted-products">Amazon Discounted Products</a>.</p>
    </section>
    <section id="features" class="rv">
      <h2>🎯 Why the website is easy to use</h2>
      <ul>
        <li>Selectors for deal price, You Save, discount %, rating, Prime, Amazon Choice, coupons, bank offers and EMI.</li>
        <li>Broad categories, sub-categories, popular brands and search.</li>
        <li>A light, fast page that fits mobile screens without sideways scrolling.</li>
      </ul>
    </section>
    <section id="data" class="rv">
      <h2>🍪 What data do we collect?</h2>
      <p>We do not ask for any account, password, card or payment details.</p>
      <ul>
        <li><strong>Visit statistics:</strong> to understand how the website is used, we record anonymous visit data such as the page, the referring site, the device type and a random visitor cookie. Your IP address is not stored directly, only in a hashed form.</li>
        <li><strong>Advertising:</strong> our pages show banner ads served by a third-party ad network. The ad network may use cookies or similar technology to show and measure ads. You can limit this through your browser settings.</li>
        <li><strong>Amazon links:</strong> after you click an Amazon link, Amazon’s own cookies and tracking apply, including the tracking used for affiliate commissions. See Amazon’s privacy notice for details.</li>
        <li><strong>Third-party resources:</strong> fonts and icons load from content delivery networks, which may keep ordinary server logs.</li>
        <li><strong>Browser storage:</strong> a few preferences may stay in your browser only.</li>
      </ul>
      <p>We do not sell your personal data. You can delete or block cookies in your browser at any time, and the website will still work.</p>
      <h3>Children</h3>
      <p>This website is not meant for children under 13, and we do not knowingly collect their data.</p>
    </section>
    <section id="accuracy" class="rv">
      <h2>⚠️ Accuracy of prices and information</h2>
      <p>Product titles, images, prices, ratings and offers come from Amazon’s public product pages. Prices and availability can change at any time, and our data can lag by a short time. <strong>Please confirm the final price and details on the Amazon product page before you buy.</strong> We do not guarantee the quality of any product or the conduct of any seller.</p>
    </section>
    <section id="contact" class="rv">
      <h2>📝 Changes and contact</h2>
      <p>We may update this policy from time to time. The “Last updated” date at the top shows the latest version. Continuing to use the website means that you accept the updated policy.</p>
<?php if (CONTACT_MAIL !== ''): ?>
      <p>Questions? Email us at <a href="mailto:<?= e(CONTACT_MAIL) ?>"><?= e(CONTACT_MAIL) ?></a>.</p>
<?php endif; ?>
      <a class="cta" href="/">🔥 Browse today’s deals</a>
    </section>
    <div class="adbox"><div data-banner-id="<?= AD_BANNER_BOTTOM ?>"></div></div>
  </article>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
