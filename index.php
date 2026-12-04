<?php
$pageTitle = 'Talent development for live streamers and creators';
$pageDescription = 'Kutitap Collective trains, manages and supports Filipino live streamers and content creators. Sa Kutitap, ikaw ang bida!';
require __DIR__ . '/includes/header.php';
?>
<!-- Text from the Kutitap Collective site: owner to approve before launch -->

<section class="hero">
  <p class="eyebrow">Welcome to Kutitap Collective!</p>
  <h1>Sa Kutitap, ikaw ang bida!</h1>
  <p>Hala, finally! We’re so glad you’re here. Let’s give you the chismis (the good kind) about us:
     talent development for live streamers and content creators, helping Filipino creators build careers that last.</p>
  <div class="btn-group">
    <a class="btn btn-primary" href="/contact.php?topic=creator">Be our next bida</a>
    <a class="btn btn-outline" href="#what-we-do">What we do</a>
  </div>
</section>

<ul class="trust-list" aria-label="About Kutitap at a glance">
  <li><strong>Over a year</strong> helping creators level up</li>
  <li><strong>Registered in the Philippines</strong> Securities and Exchange Commission (SEC)</li>
  <li><strong>Registered in the United Kingdom</strong>
    <a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">Companies House · Company no. 15636941<span class="visually-hidden"> (opens in a new tab)</span></a></li>
</ul>

<section class="split" aria-labelledby="who-are-we">
  <div>
    <p class="eyebrow">Who are we?</p>
    <h2 id="who-are-we">Your guide and partner in this wild, wonderful digital journey.</h2>
    <p>Kutitap Collective is legit: we’re registered in the Philippines, certified to spread good vibes and digital know-how.
       We’ve been helping peeps level up their digital game for over a year.</p>
    <p>Whatever the name, our mission is simple: to be your guide and partner in this wild, wonderful digital journey and leadership training.</p>
    <p class="tagline">Basta, one goal lang talaga: tulungan ka.</p>
    <a href="/about.php">More about us →</a>
  </div>
  <div class="definition">
    <p class="word">Kutitap</p>
    <p class="say">ku·ti·tap · Filipino · “to twinkle”</p>
    <p>We look for the spark in every creator, then help it shine with skills, support and opportunities.</p>
  </div>
</section>

<section aria-labelledby="what-we-do">
  <p class="eyebrow">What do we do?</p>
  <h2 id="what-we-do">Here’s the lowdown, straight from our funky, techie, but heart-ful core.</h2>
  <div class="card-grid">
    <?php
    // The five services (the same list is on services.php)
    require __DIR__ . '/includes/services-list.php';
    foreach (SERVICES as $i => $service): ?>
      <article class="card">
        <span class="num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
        <p class="eyebrow"><?= htmlspecialchars($service['label']) ?></p>
        <h3><?= htmlspecialchars($service['title']) ?></h3>
        <p><?= htmlspecialchars($service['text']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
  <p><a class="btn btn-outline" href="/contact.php?topic=creator">Want to be our next creator? Get updates on applications</a></p>
</section>

<section aria-labelledby="many-faces">
  <p class="eyebrow">Our many faces (but one heart)</p>
  <h2 id="many-faces">Many names, one mission.</h2>
  <p>You might know us as:</p>
  <ul class="pill-list">
    <li>Alliance de GTK</li>
    <li><a href="/izar-connect.php">Izar Connect Institute</a></li>
    <li>Weekend Palooza Initiative</li>
    <li>Homing Heroes Mission</li>
    <li>Elite Media Mentors Guild</li>
    <li>Mother Tony Initiative</li>
  </ul>
  <a href="/initiatives.php">Explore our initiatives →</a>
</section>

<div class="cta-band">
  <h2>IZAR Connect</h2>
  <p>The Izar Connect Institute is one of Kutitap’s many faces: our home for internships and training, run together with Izar Connect.</p>
  <div class="btn-group">
    <a class="btn btn-primary" href="/izar-connect.php">Learn about IZAR Connect</a>
  </div>
</div>

<section aria-labelledby="whats-next">
  <p class="eyebrow">What’s next?</p>
  <h2 id="whats-next">Abangan! Baka ikaw na ang next big thing in the digital world.</h2>
  <p>Stay tuned for updates, workshops, and events. For now, stay connected: we’re here to make sure your digital dreams become reality.</p>
  <div class="btn-group">
    <a class="btn btn-primary" href="/contact.php#contact-form">Keep me updated</a>
    <a class="btn btn-outline" href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
