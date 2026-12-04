<?php
$pageTitle = 'Kutitap World';
$pageDescription = 'The five Kutitap spaces on Izar Connect: Mother Tony’s Store, Kutitap Resources, Lakas ng Lima (Mobile Legends tournament), House of GTK and Weekend Palooza.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/izar-family.php';

// Short helper: an external link that says (screen readers) it opens in a new tab
function outLink(string $url, string $text): string
{
    return '<a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener">' . $text
         . ' ↗<span class="visually-hidden"> (opens in a new tab)</span></a>';
}

// Look up a space by its id, for its colour and icon
$spaces = [];
foreach (KUTITAP_SPACES as $n => $s) {
    $spaces[$s['id']] = $s + ['no' => sprintf('%02d', $n + 1)];
}

// The coloured "screen" shown beside each section (decoration only)
function screen(array $s): string
{
    return '<div class="feature-screen" style="--ch: ' . $s['color'] . '" aria-hidden="true">'
         . '<span class="channel-no">CH ' . $s['no'] . '</span>'
         . '<span class="feature-icon">' . $s['icon'] . '</span>'
         . '<span class="channel-kind">' . htmlspecialchars($s['kind']) . '</span></div>';
}
?>
<!-- Summarised from izarconnect.com/kutitap/ and its pages (December 2026): owner to approve, re-check before launch -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> Kutitap World</p>
  <h1>Five spaces, one sky</h1>
  <p>Kutitap is more than streaming. These are the spaces Kutitap runs on Izar Connect: pick a star to jump to it.</p>
</div>

<section aria-labelledby="map-heading">
  <h2 id="map-heading" class="visually-hidden">Map of Kutitap World</h2>
  <?php require __DIR__ . '/includes/constellation.php'; ?>
</section>

<section class="feature" id="mother-tony" aria-labelledby="mt-heading">
  <?= screen($spaces['mother-tony']) ?>
  <div>
    <p class="eyebrow">Shop</p>
    <h2 id="mt-heading">Mother Tony’s Store</h2>
    <p>The fun-loving arm of Kutitap Collective: a young e-commerce shop for general household and personal items,
       with humour mixed into every order.</p>
    <ul class="link-row">
      <li><?= outLink('https://shopee.ph/mothertony', 'Shop on Shopee') ?></li>
      <li><?= outLink('https://www.facebook.com/mothertony', 'Facebook') ?></li>
      <li><?= outLink($spaces['mother-tony']['url'], 'Store page on Izar Connect') ?></li>
    </ul>
  </div>
</section>

<section class="feature" id="resources" aria-labelledby="res-heading">
  <?= screen($spaces['resources']) ?>
  <div>
    <p class="eyebrow">Read</p>
    <h2 id="res-heading">Kutitap Resources</h2>
    <p>A place for printable material about Kutitap.</p>
    <ul class="status-list">
      <li><strong>Flyers</strong> <span class="badge">Coming soon</span></li>
      <li><strong>Brochures</strong> <span class="badge">Coming soon</span></li>
    </ul>
    <ul class="link-row">
      <li><?= outLink($spaces['resources']['url'], 'Resources on Izar Connect') ?></li>
    </ul>
  </div>
</section>

<section class="feature" id="lakas-ng-lima" aria-labelledby="lnl-heading">
  <?= screen($spaces['lakas-ng-lima']) ?>
  <div>
    <p class="eyebrow">Play</p>
    <h2 id="lnl-heading">Lakas ng Lima</h2>
    <p>Kutitap’s <strong>Mobile Legends: Bang Bang</strong> tournament. “Lakas ng lima” means “the strength of five”,
       one for every player on a team.</p>
    <ul class="link-row">
      <li><?= outLink('https://izarconnect.com/kutitap/lakasnglima/howtojoin/', 'How to join') ?></li>
      <li><?= outLink('https://izarconnect.com/kutitap/lakasnglima/mechanics/', 'Mechanics') ?></li>
      <li><?= outLink('https://izarconnect.com/kutitap/lakasnglima/prizes/', 'Prizes') ?></li>
      <li><?= outLink('https://izarconnect.com/kutitap/lakasnglima/winners/', 'Winners') ?></li>
    </ul>
  </div>
</section>

<section class="feature" id="house-of-gtk" aria-labelledby="gtk-heading">
  <?= screen($spaces['house-of-gtk']) ?>
  <div>
    <p class="eyebrow">Grow</p>
    <h2 id="gtk-heading">House of GTK</h2>
    <p class="feature-quote">Empowering Streams, Amplifying Dreams</p>
    <p>A boutique non-profit collective for streamers, started to help them grow. What it offers:</p>
    <ul class="check-list">
      <li>Advice on stream content, from gaming to creative shows</li>
      <li>Organising streams</li>
      <li>Personal development, like confidence and engaging with your audience</li>
    </ul>
    <ul class="link-row">
      <li><?= outLink('https://www.facebook.com/houseofGTK', 'Facebook') ?></li>
      <li><?= outLink('https://www.instagram.com/houseofGTK', 'Instagram') ?></li>
      <li><?= outLink('https://kumu.live/gtk', 'Kumu') ?></li>
      <li><?= outLink($spaces['house-of-gtk']['url'], 'House of GTK on Izar Connect') ?></li>
    </ul>
  </div>
</section>

<section class="feature" id="weekend-palooza" aria-labelledby="wp-heading">
  <?= screen($spaces['weekend-palooza']) ?>
  <div>
    <p class="eyebrow">Meet</p>
    <h2 id="wp-heading">Weekend Palooza</h2>
    <p>A weekend for creators and friends to get together, perform and unwind, away from the screen.</p>
    <dl class="event-facts">
      <div><dt>Last edition</dt><dd>Weekend Palooza 2025, 8–10 February 2025</dd></div>
      <div><dt>Where</dt><dd>Don Miguel Bonsai Farm and Private Resort, Bamban, Tarlac</dd></div>
    </dl>
    <ul class="link-row">
      <li><?= outLink('https://izarconnect.com/kutitap/palooza/agenda/', 'See the 2025 agenda') ?></li>
      <li><?= outLink($spaces['weekend-palooza']['url'], 'Palooza on Izar Connect') ?></li>
    </ul>
  </div>
</section>

<p class="note">Details on this page come from izarconnect.com and may change. The Izar Connect pages always have the latest information.</p>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
