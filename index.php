<?php
$pageTitle = 'A talent-centric agency for live streamers';
$pageDescription = 'Kutitap Collective is a talent-centric agency that nurtures and represents live streamers. Explore Kutitap World: Mother Tony’s Store, House of GTK, Lakas ng Lima, Weekend Palooza and more.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/izar-family.php';
?>
<!-- Kutitap Collective information (based on izarconnect.com/kutitap/): owner to approve before launch -->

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

<!-- WELCOME: who Kutitap is, plus a "creator pass" card with the key facts -->
<section class="welcome split" id="welcome" aria-labelledby="welcome-heading">
  <div>
    <p class="eyebrow">Hello from Kutitap</p>
    <h2 id="welcome-heading" class="welcome-heading">
      <?php
      // Each word in its own span so they can appear one after another (see .word in style.css)
      $words = ['We', 'help', 'live', 'streamers', '<span class="marker">twinkle</span>.'];
      foreach ($words as $i => $word): ?>
        <span class="word" style="--i: <?= $i ?>"><?= $word ?></span>
      <?php endforeach; ?>
    </h2>
    <p class="lead">Kutitap Collective is a talent-centric agency specialising in nurturing and representing
       live streamers. From the first stream to the big stage, we help creators find their spark and keep it shining.</p>
    <div class="btn-group">
      <a class="btn btn-primary" href="/kutitap-world.php">Explore Kutitap World</a>
      <a class="btn btn-outline" href="/about.php">About us</a>
    </div>
  </div>

  <aside class="pass" aria-label="Kutitap Collective at a glance">
    <p class="pass-top"><span aria-hidden="true">✦</span> Kutitap pass</p>
    <dl>
      <div><dt>Focus</dt><dd>Live streamers &amp; creators</dd></div>
      <div><dt>Registered</dt><dd>Philippines (SEC) &amp; United Kingdom</dd></div>
      <div><dt>UK company no.</dt><dd><a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">15636941<span class="visually-hidden"> on Companies House (opens in a new tab)</span></a></dd></div>
      <div><dt>Family</dt><dd>Izar Connect</dd></div>
      <div><dt>Spaces</dt><dd><?= count(KUTITAP_SPACES) ?> and counting</dd></div>
    </dl>
    <p class="pass-code" aria-hidden="true">KTP ✦ <?= date('Y') ?></p>
  </aside>
</section>

<!-- WHAT WE DO: the two words from our tagline -->
<section aria-labelledby="duo-heading">
  <p class="eyebrow">What we do</p>
  <h2 id="duo-heading">Two words, one job</h2>
  <div class="duo">
    <article class="duo-card">
      <p class="duo-word" aria-hidden="true">Nurture</p>
      <h3>We help you grow</h3>
      <p>Skills, confidence and content ideas: we guide streamers as they learn the craft and build a community around their streams.</p>
    </article>
    <article class="duo-card duo-card-alt">
      <p class="duo-word" aria-hidden="true">Represent</p>
      <h3>We stand behind you</h3>
      <p>We look after our talents and the opportunities that come their way, so they can keep their focus on streaming.</p>
    </article>
  </div>
</section>

<!-- KUTITAP WORLD: the five spaces as a channel guide -->
<section aria-labelledby="channels-heading">
  <p class="eyebrow">Kutitap World</p>
  <h2 id="channels-heading">Five channels to tune in to</h2>
  <p>Shop, read, play, grow and meet: every Kutitap space has its own home on Izar Connect.</p>
  <?php require __DIR__ . '/includes/kutitap-spaces.php'; ?>
</section>

<!-- IZAR CONNECT: a short strip linking to the family page -->
<section class="family-strip" aria-labelledby="strip-heading">
  <div>
    <p class="eyebrow">Part of something bigger</p>
    <h2 id="strip-heading">One of the Izar Connect family</h2>
    <p>Kutitap shares a home, and a joint internship, with its sister organisations.</p>
  </div>
  <ul class="family-list">
    <?php foreach (IZAR_FAMILY as $member): ?>
      <li style="--tile: <?= $member['color'] ?>"><?= htmlspecialchars($member['name']) ?></li>
    <?php endforeach; ?>
  </ul>
  <a class="btn btn-secondary" href="/izar-connect.php">Meet the family</a>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
