<?php
$pageTitle = 'Helping live streamers shine';
$pageDescription = 'Kutitap Collective trains, manages and looks after live streamers, from Manila and London. Level up with us, join a programme or play in Lakas ng Lima.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/kutitap-data.php';
require __DIR__ . '/includes/izar-family.php';
?>
<!-- Kutitap Collective home page: our own wording. Owner to approve before launch -->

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
    <p class="lead">Kutitap Collective trains streamers, manages their careers, puts them on stage and looks
       after them when the camera is off. One crew, working from <?= KUTITAP_BASES ?>.</p>
    <div class="btn-group">
      <a class="btn btn-primary" href="/contact.php?topic=creator#contact-form">Join as a streamer</a>
      <a class="btn btn-outline" href="#level-up">See how we help</a>
    </div>
  </div>

  <aside class="pass" aria-label="Kutitap Collective at a glance">
    <p class="pass-top"><span aria-hidden="true">✦</span> Kutitap pass</p>
    <dl>
      <div><dt>For</dt><dd>Live streamers &amp; creators</dd></div>
      <div><dt>Based in</dt><dd><?= KUTITAP_BASES ?></dd></div>
      <div><dt>Registered</dt><dd>SEC Philippines · <a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">UK no. 15636941<span class="visually-hidden"> on Companies House (opens in a new tab)</span></a></dd></div>
      <div><dt>On the job</dt><dd>More than a year</dd></div>
      <div><dt>Family</dt><dd>Izar Connect</dd></div>
    </dl>
    <p class="pass-code" aria-hidden="true">KTP ✦ <?= date('Y') ?></p>
  </aside>
</section>

<!-- SERVICES: a game-style "level up" path -->
<section id="level-up" aria-labelledby="levels-heading">
  <p class="eyebrow">What we do</p>
  <h2 id="levels-heading">Level up with Kutitap</h2>
  <p>Every creator starts somewhere. Here’s the path we walk with you, one level at a time.</p>
  <?php require __DIR__ . '/includes/levels.php'; ?>
</section>

<!-- PROGRAMMES: the six names, as a channel guide -->
<section aria-labelledby="channels-heading">
  <p class="eyebrow">Our programmes</p>
  <h2 id="channels-heading">One crew, six channels</h2>
  <p>You might know us by one of these names. Different channels, same people behind them.</p>
  <?php require __DIR__ . '/includes/kutitap-spaces.php'; ?>
</section>

<!-- EVENTS: two ticket-style teasers -->
<section aria-labelledby="calendar-heading">
  <p class="eyebrow">On the calendar</p>
  <h2 id="calendar-heading">Come play, come hang out</h2>
  <div class="ticket-row">
    <a class="ticket" href="/events.php#lakas-ng-lima" style="--ch: #34D399">
      <span class="ticket-date" aria-hidden="true"><b>TBA</b>Next season</span>
      <span class="ticket-body">
        <span class="ticket-kind">Tournament · Online</span>
        <strong>Lakas ng Lima</strong>
        <span>Mobile Legends for teams of five. 16 slots, ₱3,000 for the champions.</span>
      </span>
    </a>
    <a class="ticket" href="/events.php#palooza" style="--ch: #FFC93C">
      <span class="ticket-date" aria-hidden="true"><b>TBA</b>Philippines</span>
      <span class="ticket-body">
        <span class="ticket-kind">Getaway · In person</span>
        <strong>Weekend Palooza</strong>
        <span>The next creators’ weekend is in the works. Date and place coming soon.</span>
      </span>
    </a>
  </div>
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
