<?php
$pageTitle = 'Programmes';
$pageDescription = 'Kutitap’s six programmes: Alliance de GTK, Izar Connect Institute, Weekend Palooza, Homing Heroes Mission, Elite Media Mentors Guild and Mother Tony’s Store.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/kutitap-data.php';

// Links that start with "/" stay on this site; the rest open in a new tab
function programmeLink(string $label, string $url, string $name): string
{
    $label = htmlspecialchars($label);
    if (str_starts_with($url, '/')) {
        return '<a href="' . htmlspecialchars($url) . '">' . $label . ' →</a>';
    }
    return '<a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener">' . $label
         . ' ↗<span class="visually-hidden"> (' . htmlspecialchars($name) . ', opens in a new tab)</span></a>';
}
?>
<!-- Programmes: our own wording. Owner to approve before launch -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> Programmes</p>
  <h1>Six channels, one crew</h1>
  <p>Kutitap works under a few different names. Each one does a different job for creators,
     and the same team runs them all. Pick a star to jump straight there.</p>
</div>

<section aria-labelledby="map-heading">
  <h2 id="map-heading" class="visually-hidden">Map of Kutitap’s programmes</h2>
  <?php require __DIR__ . '/includes/constellation.php'; ?>
</section>

<?php foreach (KUTITAP_PROGRAMMES as $n => $p): ?>
  <section class="feature" id="<?= $p['id'] ?>" aria-labelledby="<?= $p['id'] ?>-heading">
    <div class="feature-screen" style="--ch: <?= $p['color'] ?>" aria-hidden="true">
      <span class="channel-no">CH <?= sprintf('%02d', $n + 1) ?></span>
      <span class="feature-icon"><?= $p['icon'] ?></span>
      <span class="channel-kind"><?= htmlspecialchars($p['kind']) ?></span>
    </div>
    <div>
      <p class="eyebrow"><?= htmlspecialchars($p['kind']) ?></p>
      <h2 id="<?= $p['id'] ?>-heading"><?= htmlspecialchars($p['name']) ?></h2>
      <?php if (!empty($p['facts'])): ?>
        <dl class="fact-chips" style="--ch: <?= $p['color'] ?>">
          <?php foreach ($p['facts'] as [$label, $value]): ?>
            <div><dt><?= htmlspecialchars($label) ?></dt><dd><?= htmlspecialchars($value) ?></dd></div>
          <?php endforeach; ?>
        </dl>
      <?php endif; ?>
      <p><?= htmlspecialchars($p['more']) ?></p>

      <?php if (!empty($p['list'])): ?>
        <ul class="check-list">
          <?php foreach ($p['list'] as $item): ?>
            <li><?= htmlspecialchars($item) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <ul class="link-row">
        <?php foreach ($p['links'] as [$label, $url]): ?>
          <li><?= programmeLink($label, $url, $p['name']) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
<?php endforeach; ?>

<section class="soon" aria-labelledby="soon-heading">
  <p class="eyebrow">Coming soon</p>
  <h2 id="soon-heading">Kutitap flyers and brochures</h2>
  <p>Printable guides about our programmes are on the way. Want one when they’re ready?
     <a href="/contact.php#contact-form">Send us a message</a>.</p>
</section>

<?php require __DIR__ . '/includes/stay-in-loop.php'; ?>
<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
