<?php
// includes/config.php - site ki saari common settings yahin se badlein
const SITE_NAME   = 'Discounted Products';
const SITE_URL    = 'https://discounted-products.liveblog365.com';   // bina trailing slash
const SITE_LOGO   = '/images/logo.png';                              // full logo (footer, schema)
const SITE_MARK   = '/images/logo-mark.png';                         // chhota cart icon (header)
const SITE_OG     = '/images/og-default.jpg';                        // share image 1200x630
const ASSET_V     = '20261123';                                      // css/js badlo to ye number badal do (cache bust)
const CONTACT_MAIL = '';                                             // apna email (khali = hide)
const AFFILIATE_TAG = '09988-21';                                    // Amazon affiliate tag (deal finder ke Amazon links me lagta hai) - yahan badlein
const AD_SCRIPT   = 'https://js.mbidadm.com/static/scripts.js';
const AD_PID      = '432978';
const AD_BANNER_TOP    = '2018474';
const AD_BANNER_BOTTOM = '2018472';

// Menu / footer links (clean URLs - .php nahi)
$NAV = [
    ['Home',                       '/',                              'fa-house'],
    ['Amazon Deal Finder',         '/amazon-deal-finder',            'fa-magnifying-glass-dollar'],
    ['Discounted Products',        '/discounted-products',           'fa-tags'],
    ['Amazon Discounted Products', '/amazon-discounted-products',    'fa-cart-shopping'],
    ['Developer API',              '/developer-api',                 'fa-code'],
    ['Privacy Policy',             '/privacy-policy',                'fa-shield-halved'],
];
$FOOTER_LINKS = [
    ['Privacy Policy',       '/privacy-policy'],
    ['Amazon Deal Finder',   '/amazon-deal-finder'],
    ['Discounted Products',  '/discounted-products'],
    ['Amazon Discounted Products', '/amazon-discounted-products'],
    ['Developer API',        '/developer-api'],
];
$SOCIAL = [   // [icon, naam, link]  - link khali ('') = icon hide
    ['fa-telegram',   'Telegram',  'https://t.me/'],
    ['fa-whatsapp',   'WhatsApp',  'https://whatsapp.com/channel/'],
    ['fa-instagram',  'Instagram', 'https://instagram.com/'],
    ['fa-facebook-f', 'Facebook',  'https://facebook.com/'],
    ['fa-youtube',    'YouTube',   'https://youtube.com/'],
    ['fa-x-twitter',  'X',         'https://x.com/'],
];
// Sidebar quick selectors: [label, index.php ka deep link]
$QUICK = [
    ["🔥 Today's Deals",   '/?f=today'],
    ['🅿 Prime Deals',     '/?f=prime'],
    ['🎯 Amazon Choice',   '/?f=choice'],
    ['⏱ Limited Time',     '/?f=ltd'],
    ['🎟 Extra Coupons',   '/?f=coupon'],
    ['🏦 Bank Offers',     '/?f=bank'],
    ['🪙 Under ₹99',       '/?price=99'],
    ['🏷 Under ₹499',      '/?price=499'],
    ['💥 70% or more off', '/?disc=70'],
    ['⭐ 4★ & above',      '/?rating=4'],
];
// Sidebar categories (20) - index.php ke CATGROUPS se same naam. Front page par sirf pehle 13 + 'Other Products' dikhte hain.
$CATS = ['Mobile & Accessories','Computers','Electronics','Fashion & Clothes','Shoes','Watches & Jewellery','Bags & Luggage','Home & Kitchen','Tools & Hardware','Beauty & Makeup','Health & Care','Groceries','Toys & Games','Baby Products','Books','Office & Stationery','Sports & Fitness','Car & Bike','Pet Supplies','Other Products'];

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function abs_url($path){ return SITE_URL . $path; }
function render_faq(array $faq){
    foreach ($faq as $i => [$q, $a]) {
        echo '<details class="faq"' . ($i === 0 ? ' open' : '') . '><summary>' . e($q) . '</summary><div>' . $a . '</div></details>' . "\n";
    }
}
