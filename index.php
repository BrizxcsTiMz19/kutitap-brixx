<?php
$pageTitle = 'Talent development for live streamers and creators';
$pageDescription = 'Kutitap Collective trains, manages and supports Filipino live streamers and content creators. Sa Kutitap, ikaw ang bida!';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/services-list.php';
require __DIR__ . '/includes/initiatives-list.php';
require __DIR__ . '/includes/izar-family.php';
?>
<!-- Kutitap Collective information: owner to approve before launch -->

<!-- TITLE SCREEN: one full window with only the site name on a twinkling night sky.
     ("Kutitap" means "twinkle", so the stars are the theme.) -->
<section class="title-screen" aria-labelledby="site-title">
  <!-- Decoration only: tiny twinkling dots and two slowly turning orbit rings -->
  <div class="stars" aria-hidden="true"><?= str_repeat('<i></i>', 14) ?></div>
  <div class="orbit orbit-1" aria-hidden="true"><span>✦</span></div>
  <div class="orbit orbit-2" aria-hidden="true"><span>✦</span></div>

  <div class="title-wrap">
    <span class="title-star" aria-hidden="true">✦</span>
    <h1 id="site-title">
      <span class="title-main">
        <?php foreach (str_split('Kutitap') as $i => $letter): ?><span class="letter" style="--i: <?= $i ?>"><?= $letter ?></span><?php endforeach; ?>
      </span>
      <span class="title-sub">Collective</span>
    </h1>
  </div>

  <a class="scroll-cue" href="#welcome">Scroll <span aria-hidden="true">↓</span><span class="visually-hidden"> to the welcome section</span></a>
</section>

<section class="welcome split" id="welcome" aria-labelledby="welcome-heading">
  <div class="hero-text">
    <p class="chip"><span aria-hidden="true">✦</span> Talent development for live streamers &amp; creators</p>
    <h2 id="welcome-heading" class="welcome-heading">
      <?php
      // Each word in its own span so they can appear one after another (see .word in style.css)
      $words = ['Sa', 'Kutitap,', 'ikaw', 'ang', '<span class="marker">bida</span>!'];
      foreach ($words as $i => $word): ?>
        <span class="word" style="--i: <?= $i ?>"><?= $word ?></span>
      <?php endforeach; ?>
    </h2>
    <p>Hala, finally! We’re so glad you’re here. Kutitap Collective helps Filipino live streamers and
       content creators build careers that last, with training, management and a community that has your back.</p>
    <div class="btn-group">
      <a class="btn btn-primary" href="/contact.php?topic=creator#contact-form">Be our next bida</a>
      <a class="btn btn-outline" href="/services.php">Our services</a>
    </div>
  </div>

  <ul class="fact-panel" aria-label="Kutitap Collective at a glance">
    <li><strong>Over a year</strong> helping creators level up their digital game</li>
    <li><strong>Registered in the Philippines</strong> with the Securities and Exchange Commission (SEC)</li>
    <li><strong>Registered in the United Kingdom</strong>
      <a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">Companies House no. 15636941<span class="visually-hidden"> (opens in a new tab)</span></a></li>
  </ul>
</section>

<section aria-labelledby="services-heading">
  <p class="eyebrow">What we do</p>
  <h2 id="services-heading">Five ways we help you shine</h2>
  <div class="card-grid">
    <?php foreach (SERVICES as $i => $service): ?>
      <article class="card">
        <span class="card-icon" aria-hidden="true"><?= $service['icon'] ?></span>
        <p class="label"><?= htmlspecialchars($service['label']) ?></p>
        <h3><?= htmlspecialchars($service['title']) ?></h3>
        <p><?= htmlspecialchars($service['text']) ?></p>
      </article>
    <?php endforeach; ?>
    <article class="card highlight">
      <h3>Want to be our next creator?</h3>
      <p>Tell us a bit about yourself and we’ll keep you posted on applications.</p>
      <a class="btn btn-secondary" href="/contact.php?topic=creator#contact-form">Get updates</a>
    </article>
  </div>
</section>

<section class="split" aria-labelledby="who-heading">
  <div>
    <p class="eyebrow">Who we are</p>
    <h2 id="who-heading">Your partner for the digital journey</h2>
    <p>Kutitap Collective is a registered organisation in the Philippines and the UK, helping people grow in the digital space,
       especially live streamers and content creators. Our mission: to be your guide and partner in this wild, wonderful
       digital journey and in leadership training.</p>
    <p class="tagline">Basta, one goal lang talaga: tulungan ka.</p>
    <a href="/about.php">More about us →</a>
  </div>
  <div class="highlight">
    <h3>Why “Kutitap”?</h3>
    <p><em>Kutitap</em> is Filipino for “to twinkle”. We look for the spark in every creator, then help it shine
       with skills, support and opportunities.</p>
  </div>
</section>

<section aria-labelledby="family-heading">
  <p class="eyebrow">The Kutitap family</p>
  <h2 id="family-heading">Many names, one mission</h2>
  <p>You might know us through one of these six initiatives:</p>
  <?php require __DIR__ . '/includes/constellation.php'; ?>
  <div class="card-grid">
    <article class="card">
      <h3>Our initiatives</h3>
      <p>Different names, the same team and the same goal: helping you shine.</p>
      <a href="/initiatives.php">Explore our initiatives →</a>
    </article>
    <article class="card">
      <h3>IZAR Connect internships</h3>
      <p>Through the Izar Connect Institute, we run a remote joint internship with Terraland Europe and Tinig UK:
         marketing, web, design, CRM and more.</p>
      <a href="/izar-connect.php">See the internship →</a>
    </article>
    <article class="card">
      <h3>Say hello</h3>
      <p>Creators, brands, partners, parents and guardians: we’d love to hear from you.</p>
      <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
    </article>
  </div>
</section>

<section aria-labelledby="world-heading">
  <p class="eyebrow">The Kutitap world</p>
  <h2 id="world-heading">Shop, play, learn and unwind</h2>
  <p>Beyond streaming, these Kutitap spaces live on Izar Connect:</p>
  <?php require __DIR__ . '/includes/kutitap-spaces.php'; ?>
  <p><a href="/izar-connect.php">Meet the whole Izar Connect family →</a></p>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
