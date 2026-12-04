<?php
$pageTitle = 'About Us';
$pageDescription = 'Meet Kutitap Collective: a crew from Manila and London helping live streamers find their spark and keep it shining. Registered in the Philippines and the United Kingdom.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/kutitap-data.php';

// What we believe (our own words)
$values = [
    ['🌱', 'Small channels count', 'You don’t need a big following to start with us. We care about the spark, not the subscriber count.', '#34D399'],
    ['💛', 'People before numbers', 'A good stream comes from a creator who is doing okay. We look after the person first.', '#FFC93C'],
    ['🤝', 'Grow together', 'Our streamers learn from each other, stream together and cheer each other on.', '#A799FF'],
];

// Moments so far: only dates we can stand behind. Owner to check and add more.
$timeline = [
    ['2023', 'The first Weekend Palooza', 'Creators and friends get together off-screen for the first time.'],
    ['2024', 'Mother Tony’s Store opens', 'Kutitap’s own online shop starts selling on Shopee.'],
    ['Feb 2025', 'Palooza in Tarlac', 'Three days at a farm resort in Bamban: pool parties, an open stage and a soirée.'],
    ['Today', 'Two countries, six programmes', 'Registered in the Philippines and the UK, with one crew running all six programmes.'],
    ['Next', 'Lakas ng Lima, new season', 'Our Mobile Legends tournament returns. Date to be announced.'],
];

// The two cities, with the time there right now (main.js keeps the clocks ticking)
$cities = [
    ['Manila', 'Philippines', 'PH', 'Asia/Manila', 'Registered with the Securities and Exchange Commission (SEC).'],
    ['London', 'United Kingdom', 'UK', 'Europe/London', 'Kutitap Collective Limited, registered in England and Wales, company no. 15636941.'],
];
?>
<!-- About Kutitap Collective: our own wording. Owner to approve before launch -->

<!-- HERO: night-sky band with the headline and three quick facts -->
<section class="about-hero" aria-labelledby="about-heading">
  <div class="stars" aria-hidden="true"><?= str_repeat('<i></i>', 14) ?></div>
  <span class="about-hero-star" aria-hidden="true">✦</span>
  <p class="chip chip-dark"><span aria-hidden="true">✦</span> About Us</p>
  <h1 id="about-heading">Meet the crew behind <span class="join-glow">the twinkle.</span></h1>
  <p class="about-hero-lead">We help live streamers find their spark, and keep it shining.</p>
  <ul class="about-facts">
    <li><b>1+ year</b> helping creators</li>
    <li><b>2 cities</b> <?= KUTITAP_BASES ?></li>
    <li><b>6 programmes</b> one crew</li>
  </ul>
</section>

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

<!-- TIMELINE -->
<section aria-labelledby="timeline-heading">
  <p class="eyebrow">So far</p>
  <h2 id="timeline-heading">A few bright moments</h2>
  <ol class="story-line">
    <?php foreach ($timeline as [$when, $title, $text]): ?>
      <li class="story-point<?= $when === 'Next' ? ' is-next' : '' ?>">
        <span class="story-when"><?= htmlspecialchars($when) ?></span>
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($text) ?></p>
      </li>
    <?php endforeach; ?>
  </ol>
</section>

<!-- VALUES -->
<section id="values" class="no-cv" aria-labelledby="values-heading">
  <p class="eyebrow">What we believe</p>
  <h2 id="values-heading">Three things we stick to</h2>
  <ul class="value-grid">
    <?php foreach ($values as $i => [$icon, $title, $text, $color]): ?>
      <li class="value-card" style="--ch: <?= $color ?>">
        <span class="value-no" data-no="0<?= $i + 1 ?>" aria-hidden="true"></span>
        <span class="value-blob" aria-hidden="true"><?= $icon ?></span>
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($text) ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- TWO CITIES with live clocks -->
<section aria-labelledby="registered-heading">
  <p class="eyebrow">Officially registered</p>
  <h2 id="registered-heading">Two cities, one crew</h2>
  <p>When Manila signs off for the night, London is just getting going. Here’s the time in each right now.</p>
  <div class="city-grid">
    <?php foreach ($cities as [$city, $country, $code, $zone, $reg]):
        $now = new DateTimeImmutable('now', new DateTimeZone($zone));
        $hour = (int) $now->format('G');
        $isDay = $hour >= 6 && $hour < 18; ?>
      <article class="city <?= $isDay ? 'is-day' : 'is-night' ?>" data-zone="<?= $zone ?>">
        <div class="city-top">
          <span class="country-code" aria-hidden="true"><?= $code ?></span>
          <span class="city-sky" aria-hidden="true"><?= $isDay ? '☀️' : '🌙' ?></span>
        </div>
        <p class="city-time"><time class="city-clock"><?= $now->format('g:i A') ?></time></p>
        <h3><?= $city ?> · <?= $country ?></h3>
        <p><?= htmlspecialchars($reg) ?></p>
        <?php if ($code === 'UK'): ?>
          <a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">View on Companies House ↗<span class="visually-hidden"> (opens in a new tab)</span></a>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- OTHER NAMES as "Hello, we're also" name tags -->
<section class="no-cv" aria-labelledby="names-heading">
  <p class="eyebrow">You might know us as</p>
  <h2 id="names-heading">Our other name tags</h2>
  <ul class="name-tags">
    <?php foreach (KUTITAP_PROGRAMMES as $p): ?>
      <li class="name-tag" style="--ch: <?= $p['color'] ?>">
        <a href="/kutitap-world.php#<?= $p['id'] ?>">
          <span class="name-tag-top" aria-hidden="true">HELLO <small>we’re also</small></span>
          <span class="name-tag-name"><span aria-hidden="true"><?= $p['icon'] ?></span> <?= htmlspecialchars($p['name']) ?></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
  <p>Kutitap is also part of the <a href="/izar-connect.php">Izar Connect family</a>, where our internships run.</p>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
