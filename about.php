<?php
$pageTitle = 'About Us';
$pageDescription = 'Meet Kutitap Collective: a crew from Manila and London helping live streamers find their spark and keep it shining. Registered in the Philippines and the United Kingdom.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/kutitap-data.php';

// What we believe (our own words)
$values = [
    ['🌱', 'Small channels count', 'You don’t need a big following to start with us. We care about the spark, not the subscriber count.'],
    ['💛', 'People before numbers', 'A good stream comes from a creator who is doing okay. We look after the person first.'],
    ['🤝', 'Grow together', 'Our streamers learn from each other, stream together and cheer each other on.'],
];
?>
<!-- About Kutitap Collective: our own wording. Owner to approve before launch -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> About Us</p>
  <h1>Meet Kutitap Collective</h1>
  <p>We help live streamers find their spark, and keep it shining.</p>
</div>

<section class="split" aria-labelledby="story-heading">
  <div>
    <p class="eyebrow">Our story</p>
    <h2 id="story-heading">Named after a twinkle</h2>
    <p class="say-it"><b lang="fil">ku·ti·tap</b> <span>say it “koo-tee-tap”</span></p>
    <p><em>Kutitap</em> is a Filipino word for a twinkle, the small flash of light you notice in a dark sky.
       That’s how we see streamers: each one has a spark, and our job is to help it shine brighter.</p>
    <p>For more than a year we’ve worked with live streamers and content creators on their content,
       their confidence and their careers, with a crew split between <?= KUTITAP_BASES ?>.</p>
  </div>
  <blockquote class="quote-card">
    <p>Our mission: to walk beside creators through the online world, and help them grow into leaders.</p>
    <footer>Why we do this</footer>
  </blockquote>
</section>

<section id="values" aria-labelledby="values-heading">
  <p class="eyebrow">What we believe</p>
  <h2 id="values-heading">Three things we stick to</h2>
  <ul class="steps steps-3">
    <?php foreach ($values as [$icon, $title, $text]): ?>
      <li class="step value">
        <span class="value-icon" aria-hidden="true"><?= $icon ?></span>
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($text) ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section aria-labelledby="registered-heading">
  <p class="eyebrow">Officially registered</p>
  <h2 id="registered-heading">Two countries, one crew</h2>
  <div class="country-grid">
    <article class="country">
      <p class="country-code" aria-hidden="true">PH</p>
      <h3>Philippines · Manila</h3>
      <p>Registered with the Securities and Exchange Commission (SEC).</p>
    </article>
    <article class="country">
      <p class="country-code" aria-hidden="true">UK</p>
      <h3>United Kingdom · London</h3>
      <p>Kutitap Collective Limited, registered in England and Wales, company no. 15636941.</p>
      <a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">View on Companies House ↗<span class="visually-hidden"> (opens in a new tab)</span></a>
    </article>
  </div>
</section>

<section aria-labelledby="names-heading">
  <p class="eyebrow">You might know us as</p>
  <h2 id="names-heading">Our other names</h2>
  <ul class="space-links">
    <?php foreach (KUTITAP_PROGRAMMES as $p): ?>
      <li style="--ch: <?= $p['color'] ?>"><a href="/kutitap-world.php#<?= $p['id'] ?>"><span aria-hidden="true"><?= $p['icon'] ?></span> <?= htmlspecialchars($p['name']) ?></a></li>
    <?php endforeach; ?>
  </ul>
  <p>Kutitap is also part of the <a href="/izar-connect.php">Izar Connect family</a>, where our internships run.</p>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
