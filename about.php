<?php
$pageTitle = 'About Us';
$pageDescription = 'Kutitap Collective is a talent-centric agency specialising in nurturing and representing live streamers, registered in the Philippines and the United Kingdom.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/izar-family.php';

// How Kutitap helps a streamer, step by step
$steps = [
    ['Find your spark',     'Every stream is different. We help you work out what makes yours worth tuning in to.'],
    ['Learn the craft',     'Training and personal development: the tech, your on-cam confidence and how to engage your audience.'],
    ['Grow your community', 'Content advice, organised streams and events like Lakas ng Lima and Weekend Palooza.'],
    ['Get represented',     'We look after our talents and the opportunities that come their way.'],
];
?>
<!-- Kutitap Collective information (based on izarconnect.com/kutitap/): owner to approve before launch -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> About Us</p>
  <h1>Meet Kutitap Collective</h1>
  <p>A talent-centric agency specialising in nurturing and representing live streamers.</p>
</div>

<section class="split" aria-labelledby="story-heading">
  <div>
    <p class="eyebrow">Our story</p>
    <h2 id="story-heading">Named after a twinkle</h2>
    <p><em>Kutitap</em> is a Filipino word for a twinkle, the small flash of light you notice in a dark sky.
       That’s how we see streamers: each one has a spark, and our job is to help it shine brighter.</p>
    <p>Kutitap Collective focuses on live streamers and content creators. Around that work we run a family of spaces:
       a shop, a gaming tournament, a streamer collective, a creators’ weekend and a resource corner.</p>
  </div>
  <blockquote class="quote-card">
    <p>Every streamer has a spark. We’re here to help it twinkle.</p>
    <footer>The Kutitap promise</footer>
  </blockquote>
</section>

<section id="how-we-help" aria-labelledby="steps-heading">
  <p class="eyebrow">How we help</p>
  <h2 id="steps-heading">From first stream to big stage</h2>
  <ol class="steps">
    <?php foreach ($steps as [$title, $text]): ?>
      <li class="step">
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($text) ?></p>
      </li>
    <?php endforeach; ?>
  </ol>
</section>

<section aria-labelledby="registered-heading">
  <p class="eyebrow">Officially registered</p>
  <h2 id="registered-heading">Two countries, one team</h2>
  <div class="country-grid">
    <article class="country">
      <p class="country-code" aria-hidden="true">PH</p>
      <h3>Philippines</h3>
      <p>Registered with the Securities and Exchange Commission (SEC).</p>
    </article>
    <article class="country">
      <p class="country-code" aria-hidden="true">UK</p>
      <h3>United Kingdom</h3>
      <p>Registered with Companies House, company no. 15636941.</p>
      <a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">View on Companies House ↗<span class="visually-hidden"> (opens in a new tab)</span></a>
    </article>
  </div>
</section>

<section aria-labelledby="find-heading">
  <p class="eyebrow">Where to find us</p>
  <h2 id="find-heading">Our spaces</h2>
  <ul class="space-links">
    <?php foreach (KUTITAP_SPACES as $s): ?>
      <li style="--ch: <?= $s['color'] ?>"><a href="/kutitap-world.php#<?= $s['id'] ?>"><span aria-hidden="true"><?= $s['icon'] ?></span> <?= htmlspecialchars($s['name']) ?></a></li>
    <?php endforeach; ?>
  </ul>
  <p>Kutitap is also part of the <a href="/izar-connect.php">Izar Connect family</a>, where our internships and training run.</p>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
