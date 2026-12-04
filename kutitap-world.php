<?php
$pageTitle = 'Kutitap World';
$pageDescription = 'Grow, play, meet and shop with Kutitap: House of GTK, the Lakas ng Lima Mobile Legends tournament, Weekend Palooza and Mother Tony’s Store.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/izar-family.php';
?>
<!-- Kutitap World: our own wording; facts checked against izarconnect.com (December 2026). Owner to approve. -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> Kutitap World</p>
  <h1>Life beyond the stream</h1>
  <p>Streaming is where it starts. Around it, Kutitap runs places to grow, play, meet up and even shop.
     Pick a star to jump straight there.</p>
</div>

<section aria-labelledby="map-heading">
  <h2 id="map-heading" class="visually-hidden">Map of Kutitap World</h2>
  <?php require __DIR__ . '/includes/constellation.php'; ?>
</section>

<?php foreach (KUTITAP_SPACES as $n => $s): ?>
  <section class="feature" id="<?= $s['id'] ?>" aria-labelledby="<?= $s['id'] ?>-heading">
    <div class="feature-screen" style="--ch: <?= $s['color'] ?>" aria-hidden="true">
      <span class="channel-no">CH <?= sprintf('%02d', $n + 1) ?></span>
      <span class="feature-icon"><?= $s['icon'] ?></span>
      <span class="channel-kind"><?= htmlspecialchars($s['kind']) ?></span>
    </div>
    <div>
      <p class="eyebrow"><?= htmlspecialchars($s['kind']) ?></p>
      <h2 id="<?= $s['id'] ?>-heading"><?= htmlspecialchars($s['name']) ?></h2>
      <p><?= htmlspecialchars($s['more']) ?></p>

      <?php if (!empty($s['list'])): ?>
        <ul class="check-list">
          <?php foreach ($s['list'] as $item): ?>
            <li><?= htmlspecialchars($item) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if (!empty($s['facts'])): ?>
        <dl class="event-facts">
          <?php foreach ($s['facts'] as [$label, $value]): ?>
            <div><dt><?= htmlspecialchars($label) ?></dt><dd><?= htmlspecialchars($value) ?></dd></div>
          <?php endforeach; ?>
        </dl>
      <?php endif; ?>

      <ul class="link-row">
        <?php foreach ($s['links'] as [$label, $url]): ?>
          <li><a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($label) ?> ↗<span class="visually-hidden"> (<?= htmlspecialchars($s['name']) ?>, opens in a new tab)</span></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
<?php endforeach; ?>

<section class="soon" aria-labelledby="soon-heading">
  <p class="eyebrow">Coming soon</p>
  <h2 id="soon-heading">Kutitap flyers and brochures</h2>
  <p>Printable guides about Kutitap are on the way. Want one when they’re ready?
     <a href="/contact.php#contact-form">Send us a message</a>.</p>
</section>

<p class="note">Dates and links can change: check each page for the latest details.</p>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
