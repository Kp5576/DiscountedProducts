<?php
// developer-api.php - Public Deals API docs + live demo + code samples (8 languages)
require __DIR__ . '/includes/config.php';
const API_URL = SITE_URL . '/api.json';
$page = [
  'title'     => 'Developer API: Free Discounted Products JSON Feed (Live Example & Code)',
  'h1'        => 'Developer API',
  'desc'      => 'Free JSON feed of discounted Amazon products: API URL, live example and code in cURL, JavaScript, PHP, Python, Java, C#, Go.',
  'path'      => '/developer-api',
  'image'     => '/images/banner-live-deals.png',
  'image_alt' => 'Developer API for discounted products',
  'type'      => 'TechArticle',
  'modified'  => '2026-11-18',
];
$crumbs = [['Home', '/'], ['Developer API', '/developer-api']];
$toc = [['endpoint', 'API URL'], ['demo', 'Live example'], ['fields', 'Response fields'], ['code', 'Code in 8 languages'], ['filter', 'Filter examples'], ['rules', 'Good practice']];

$u = API_URL;
$snip = [
 'curl' => ['cURL', <<<TXT
# Saari deals (JSON)
curl -s "$u"

# Total deals aur pehli (newest) deal ka title - jq se
curl -s "$u" | jq '.total'
curl -s "$u" | jq '.deals[0].meta.basic.title'
TXT],
 'js' => ['JavaScript', <<<TXT
// Browser JavaScript (fetch)
const API = "$u";

fetch(API)
  .then(r => r.json())
  .then(data => {
    const deals = Array.isArray(data) ? data : (data.deals || []);
    const d = deals[0];                       // newest deal
    console.log(d.meta.basic.title);
    console.log(d.meta.pricing.price, d.meta.pricing.mrp, d.meta.pricing.discount);
    console.log(d.url);
  })
  .catch(console.error);
TXT],
 'node' => ['Node.js', <<<TXT
// Node.js 18+ (built-in fetch) - node deals.mjs
const API = "$u";

const res = await fetch(API);
if (!res.ok) throw new Error("HTTP " + res.status);
const data = await res.json();
const deals = Array.isArray(data) ? data : (data.deals || []);
const d = deals[0];
console.log(d.meta.basic.title);
console.log(d.meta.pricing.price, d.meta.pricing.mrp, d.meta.pricing.discount);
console.log(d.url);
TXT],
 'php' => ['PHP', <<<TXT
<?php
// PHP 7.4+
\$api = "$u";
\$ctx = stream_context_create(['http' => ['timeout' => 20]]);
\$json = file_get_contents(\$api, false, \$ctx);
if (\$json === false) { die("API request failed"); }

\$data  = json_decode(\$json, true);
\$deals = isset(\$data['deals']) ? \$data['deals'] : \$data;
\$d = \$deals[0];                          // newest deal
echo \$d['meta']['basic']['title'] . "\\n";
echo \$d['meta']['pricing']['price'] . " (MRP " . \$d['meta']['pricing']['mrp'] . ", " . \$d['meta']['pricing']['discount'] . ")\\n";
echo \$d['url'] . "\\n";
TXT],
 'python' => ['Python', <<<TXT
# pip install requests
import requests

API = "$u"
data = requests.get(API, timeout=20).json()
deals = data if isinstance(data, list) else data.get("deals", [])

d = deals[0]                      # newest deal
m = d["meta"]
print(m["basic"]["title"])
print(m["pricing"]["price"], m["pricing"]["mrp"], m["pricing"]["discount"])
print(d["url"])
TXT],
 'java' => ['Java', <<<TXT
// Java 11+ with Gson (com.google.code.gson:gson)
import com.google.gson.*;
import java.net.URI;
import java.net.http.*;

public class Deals {
    public static void main(String[] args) throws Exception {
        String api = "$u";
        HttpClient client = HttpClient.newHttpClient();
        HttpRequest req = HttpRequest.newBuilder(URI.create(api)).GET().build();
        String body = client.send(req, HttpResponse.BodyHandlers.ofString()).body();

        JsonElement root = JsonParser.parseString(body);
        JsonArray deals = root.isJsonArray() ? root.getAsJsonArray() : root.getAsJsonObject().getAsJsonArray("deals");
        JsonObject d = deals.get(0).getAsJsonObject();            // newest deal
        JsonObject meta = d.getAsJsonObject("meta");
        System.out.println(meta.getAsJsonObject("basic").get("title").getAsString());
        System.out.println(meta.getAsJsonObject("pricing").get("price").getAsString());
        System.out.println(d.get("url").getAsString());
    }
}
TXT],
 'csharp' => ['C#', <<<TXT
// .NET 6+ (top-level statements) - System.Text.Json
using System.Text.Json;

var api = "$u";
using var http = new HttpClient();
var json = await http.GetStringAsync(api);

using var doc = JsonDocument.Parse(json);
var root = doc.RootElement;
var deals = root.ValueKind == JsonValueKind.Array ? root : root.GetProperty("deals");
var d = deals[0];                                    // newest deal
var meta = d.GetProperty("meta");
Console.WriteLine(meta.GetProperty("basic").GetProperty("title").GetString());
Console.WriteLine(meta.GetProperty("pricing").GetProperty("price").GetString());
Console.WriteLine(d.GetProperty("url").GetString());
TXT],
 'go' => ['Go', <<<TXT
package main

import (
	"encoding/json"
	"fmt"
	"io"
	"net/http"
	"time"
)

func main() {
	api := "$u"
	client := http.Client{Timeout: 20 * time.Second}
	resp, err := client.Get(api)
	if err != nil {
		panic(err)
	}
	defer resp.Body.Close()
	body, _ := io.ReadAll(resp.Body)

	var feed struct {
		Status string           `json:"status"`
		Total  int              `json:"total"`
		Deals  []map[string]any `json:"deals"`
	}
	if err := json.Unmarshal(body, &feed); err != nil {
		panic(err)
	}
	d := feed.Deals[0] // newest deal
	meta := d["meta"].(map[string]any)
	basic := meta["basic"].(map[string]any)
	pricing := meta["pricing"].(map[string]any)
	fmt.Println(basic["title"])
	fmt.Println(pricing["price"], pricing["mrp"], pricing["discount"])
	fmt.Println(d["url"])
}
TXT],
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<div class="wrap">
  <nav class="bc" aria-label="Breadcrumb"><a href="/">Home</a> › <span>Developer API</span></nav>

  <header class="hero rv">
    <div class="hero-t">
      <h1>Developer API: discounted products as free JSON</h1>
      <p>Use our live deals feed in your own website, app, Telegram bot or script. One public URL, no API key, and the newest deals come first.</p>
      <div class="meta"><span class="pill">GET</span><span class="pill">JSON</span><span class="pill">No API key</span><span class="pill">CORS enabled</span></div>
      <a class="cta" href="#code">Copy code samples ↓</a><a class="cta ghost" href="/">See the deals website →</a>
    </div>
  </header>

  <div class="adbox"><div data-banner-id="<?= AD_BANNER_TOP ?>"></div></div>

  <article class="prose">
    <section id="endpoint" class="rv">
      <h2>API URL</h2>
      <p>Send a simple <strong>GET</strong> request to the URL below. The response is a JSON object with <code>status</code>, <code>total</code> and a <code>deals</code> array, newest deal first.</p>
      <div class="urlbox"><code id="apiurl"><?= e(API_URL) ?></code><button class="copy" data-copy="#apiurl" type="button">Copy URL</button></div>
      <div class="tw"><table>
        <tbody>
          <tr><th>Method</th><td>GET</td></tr>
          <tr><th>Format</th><td>JSON (UTF-8)</td></tr>
          <tr><th>Authentication</th><td>None</td></tr>
          <tr><th>Order</th><td>Newest deals first</td></tr>
          <tr><th>Updated</th><td>Daily, by an automatic updater</td></tr>
          <tr><th>CORS</th><td>Open (<code>Access-Control-Allow-Origin: *</code>), so browsers can call it directly</td></tr>
        </tbody>
      </table></div>
    </section>

    <section id="demo" class="rv">
      <h2>Live example: fetch one product from the API</h2>
      <p>This box calls the API right now from your browser and shows the newest product. It is the same request as the code samples below.</p>
      <div class="demo">
        <div class="pcard" id="demoCard" aria-live="polite"><div class="tt">Loading product…</div></div>
        <div class="code"><button class="copy" data-copy="#demoJson" type="button">Copy JSON</button><pre id="demoJson">Loading…</pre></div>
      </div>
    </section>

    <section id="fields" class="rv">
      <h2>Response fields</h2>
      <p>Each item in the <code>deals</code> array is one deal. The main fields are listed below. Some fields can be empty or missing when Amazon does not show them for a product, so always check before you use a value.</p>
      <div class="tw"><table>
        <thead><tr><th>Field</th><th>Type</th><th>Description</th></tr></thead>
        <tbody>
          <tr><td><code>status</code></td><td>string</td><td>Top level. <code>success</code> when the feed is valid.</td></tr>
          <tr><td><code>total</code></td><td>number</td><td>Top level. How many deals are in the feed.</td></tr>
          <tr><td><code>deals[]</code></td><td>array</td><td>Top level. The list of deals. The fields below belong to each item of this array.</td></tr>
          <tr><td><code>id</code></td><td>number</td><td>Increasing id. A larger id means a newer deal.</td></tr>
          <tr><td><code>url</code></td><td>string</td><td>Product link (use as given).</td></tr>
          <tr><td><code>meta.basic.title</code></td><td>string</td><td>Product title.</td></tr>
          <tr><td><code>meta.basic.brand</code></td><td>string</td><td>Brand text (may contain “Visit the … Store”; clean it if needed).</td></tr>
          <tr><td><code>meta.basic.category</code></td><td>string</td><td>Category path separated by <code>›</code> or <code>&gt;</code>.</td></tr>
          <tr><td><code>meta.pricing.price</code> / <code>price_value</code></td><td>string / number</td><td>Deal price as text and as a number.</td></tr>
          <tr><td><code>meta.pricing.mrp</code> / <code>mrp_value</code></td><td>string / number</td><td>MRP as text and as a number.</td></tr>
          <tr><td><code>meta.pricing.discount</code> / <code>discount_value</code></td><td>string / number</td><td>Discount, for example <code>-50%</code> and <code>50</code>.</td></tr>
          <tr><td><code>meta.pricing.you_save</code></td><td>string</td><td>Amount saved, for example <code>₹500</code>.</td></tr>
          <tr><td><code>meta.pricing.coupon</code></td><td>string</td><td>Coupon text, empty if none.</td></tr>
          <tr><td><code>meta.rating.rating_value</code></td><td>number</td><td>Star rating.</td></tr>
          <tr><td><code>meta.rating.ratings_count_text</code></td><td>string</td><td>For example “1,234 ratings”.</td></tr>
          <tr><td><code>meta.badges.*</code></td><td>boolean</td><td>Flags such as <code>amazon_choice</code>, <code>best_seller</code>, <code>limited_time_deal</code>.</td></tr>
          <tr><td><code>meta.delivery.*</code></td><td>mixed</td><td>Delivery text and <code>is_prime</code>.</td></tr>
          <tr><td><code>meta.availability.stock</code></td><td>string</td><td>Stock message.</td></tr>
          <tr><td><code>meta.images.main_image</code></td><td>string</td><td>Main image URL.</td></tr>
          <tr><td><code>meta.last_updated</code></td><td>number</td><td>Unix time of the last refresh.</td></tr>
        </tbody>
      </table></div>
    </section>

    <section id="code" class="rv">
      <h2>Code in popular languages</h2>
      <p>Pick a language, copy the code and run it. Every sample downloads the API URL above, reads the newest deal and prints its title, price, MRP, discount and link.</p>
      <div data-tabs>
        <div class="tabs" role="tablist">
<?php $i = 0; foreach ($snip as $k => [$label, $code]): ?>
          <button type="button" class="tab<?= $i === 0 ? ' on' : '' ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-pane="pane-<?= e($k) ?>"><?= e($label) ?></button>
<?php $i++; endforeach; ?>
        </div>
<?php $i = 0; foreach ($snip as $k => [$label, $code]): ?>
        <div class="pane" id="pane-<?= e($k) ?>" role="tabpanel"<?= $i === 0 ? '' : ' hidden' ?>>
          <div class="code"><button class="copy" data-copy="#code-<?= e($k) ?>" type="button">Copy</button><pre id="code-<?= e($k) ?>"><?= e($code) ?></pre></div>
        </div>
<?php $i++; endforeach; ?>
      </div>
    </section>

    <section id="filter" class="rv">
      <h2>Filter examples</h2>
      <p>The feed is one file, so filtering happens in your code. Here is a JavaScript example that keeps products under ₹499 with at least 4 stars and 50 percent off, and sorts them by discount.</p>
      <div class="code"><button class="copy" data-copy="#code-filter" type="button">Copy</button><pre id="code-filter"><?= e(<<<TXT
const API = "$u";
const data = await (await fetch(API)).json();
const deals = data.deals || [];

const picks = deals
  .filter(d => {
    const p = d.meta.pricing, r = d.meta.rating;
    return p.price_value > 0 && p.price_value <= 499 &&
           (p.discount_value || 0) >= 50 &&
           (r.rating_value || 0) >= 4;
  })
  .sort((a, b) => b.meta.pricing.discount_value - a.meta.pricing.discount_value)
  .slice(0, 10);

picks.forEach(d => console.log(d.meta.pricing.price, d.meta.basic.title, d.url));
TXT) ?></pre></div>
    </section>

    <section id="rules" class="rv">
      <h2>Good practice</h2>
      <ul>
        <li><strong>Cache the response.</strong> The data changes a few times a day, so cache it for at least five minutes instead of calling the API on every page view.</li>
        <li><strong>Handle missing fields.</strong> Check that a value exists before you use it.</li>
        <li><strong>Use the links as given.</strong> Product links are affiliate links. Please do not change them.</li>
        <li><strong>Show a credit.</strong> A link back to <a href="/">our deals page</a> is appreciated.</li>
        <li><strong>Prices can change.</strong> Tell your users to confirm the final price on the product page. Amazon prices change quickly.</li>
        <li><strong>No guarantee.</strong> The feed is provided free and as it is, without a promise of uptime or accuracy.</li>
      </ul>
      <p>Questions or ideas? See the <a href="/privacy-policy">policy page</a> for how we handle data, or read our guides on <a href="/discounted-products">discounted products</a> and <a href="/amazon-discounted-products">Amazon discounted products</a>.</p>
    </section>
    <div class="adbox"><div data-banner-id="<?= AD_BANNER_BOTTOM ?>"></div></div>
  </article>
</div>
<?php
$page_scripts = <<<'HTML'
<script>
(function(){
  var API='/api.json';
  var card=document.getElementById('demoCard'), pre=document.getElementById('demoJson');
  function el(t,c,x){var n=document.createElement(t);if(c)n.className=c;if(x!=null)n.textContent=x;return n;}
  fetch(API).then(function(r){ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); }).then(function(data){
    var deals=Array.isArray(data)?data:(data.deals||[]); if(!deals.length) throw new Error('Empty feed');
    var d=deals[0], m=d.meta||{}, b=m.basic||{}, p=m.pricing||{};
    pre.textContent=JSON.stringify(d,null,2);
    card.textContent='';
    var img=m.images&&m.images.main_image;
    if(img && /^https:\/\//i.test(img)){ var i=el('img'); i.src=img; i.alt=''; i.referrerPolicy='no-referrer'; i.loading='lazy'; card.appendChild(i); }
    card.appendChild(el('div','b',String(b.brand||'').replace(/^visit the\s+/i,'').replace(/\s+store$/i,'')));
    card.appendChild(el('div','tt',b.title||'(no title)'));
    var pr=el('div','pr',p.price||''); if(p.mrp){ pr.appendChild(el('span','mr',p.mrp)); } card.appendChild(pr);
    if(p.you_save) card.appendChild(el('div','sv','You Save: '+p.you_save+(p.discount?' ('+p.discount+')':'')));
    if(/^https?:\/\//i.test(d.url||'')){ var a=el('a','go','View on Amazon →'); a.href=d.url; a.target='_blank'; a.rel='noopener sponsored'; card.appendChild(a); }
  }).catch(function(err){ card.textContent='Could not load the API: '+err.message; pre.textContent='Error: '+err.message; });
})();
</script>
HTML;
require __DIR__ . '/includes/footer.php';
