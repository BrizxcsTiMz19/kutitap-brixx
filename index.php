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

<!-- TICKER: what we do, scrolling past like a stream's news ticker (decoration; the real list is below) -->
<div class="ticker" aria-hidden="true">
  <div class="ticker-track">
    <?php $tick = ['Content', 'Personal branding', 'Creator training', 'Talent management', 'Tournaments', 'Open stages', 'Meet-ups', 'A home base'];
    for ($copy = 0; $copy < 2; $copy++): foreach ($tick as $t): ?><span><?= $t ?></span><?php endforeach; endfor; ?>
  </div>
</div>

<!-- WORD OF THE DAY: what "kutitap" means, as a dictionary entry -->
<section class="word-entry" aria-labelledby="word-heading">
  <div class="word-card">
    <p class="word-tag">Word of the day <span aria-hidden="true">✦</span> Filipino</p>
    <div class="word-head">
      <h2 id="word-heading" lang="fil">ku·ti·tap</h2>
      <!-- main.js shows this button only if the browser can speak -->
      <button type="button" class="say-btn" data-say="kutitap" hidden>
        <span aria-hidden="true">🔊</span> Hear it
      </button>
    </div>
    <p class="word-sound">/koo-tee-tap/ · <i>verb</i></p>
    <ol class="word-defs">
      <li>To twinkle; to flicker with a small, bright light, like a star.</li>
      <li><i>(at Kutitap)</i> The spark a creator has before anyone else notices it.</li>
    </ol>
    <p class="word-example">“Small channel, big <b>kutitap</b>.”</p>
  </div>
  <div class="word-side">
    <p class="eyebrow">Why the name</p>
    <p class="word-side-big">A twinkle is small, but you can see it from far away.</p>
    <p>That’s every streamer we meet. Our job is to help that light get brighter, steadier and easier to find.</p>
  </div>
</section>

<div class="star-divider" aria-hidden="true"><span>✦</span><span>✧</span><span>✦</span></div>

<!-- SERVICES: a game-style "level up" path -->
<section id="level-up" aria-labelledby="levels-heading">
  <p class="eyebrow">What we do</p>
  <h2 id="levels-heading">Level up with Kutitap</h2>
  <p>Every creator starts somewhere. Here’s the path we walk with you, one level at a time.</p>
  <?php require __DIR__ . '/includes/levels.php'; ?>
</section>

<!-- NUMBERS: count up when they scroll into view (main.js); the real numbers are in the HTML -->
<section class="stats-band" aria-labelledby="stats-heading">
  <h2 id="stats-heading" class="visually-hidden">Kutitap in numbers</h2>
  <ul class="stats">
    <li><b class="stat-num" data-count="1">1</b><b>+</b><span>year helping creators</span></li>
    <li><b class="stat-num" data-count="6">6</b><span>programmes, one crew</span></li>
    <li><b class="stat-num" data-count="2">2</b><span>countries we’re registered in</span></li>
    <li><b class="stat-num" data-count="16">16</b><span>team slots per Lakas ng Lima</span></li>
  </ul>
</section>

<!-- PROGRAMMES: the six names, as a channel guide -->
<section aria-labelledby="channels-heading">
  <p class="eyebrow">Our programmes</p>
  <h2 id="channels-heading">One crew, six channels</h2>
  <p>You might know us by one of these names. Different channels, same people behind them.</p>
  <?php require __DIR__ . '/includes/kutitap-spaces.php'; ?>
</section>

<!-- WHO WE WORK WITH: one door for each kind of visitor -->
<section aria-labelledby="who-heading">
  <p class="eyebrow">Who we work with</p>
  <h2 id="who-heading">Pick your door</h2>
  <ul class="door-grid">
    <?php
    $doors = [
        ['🎥', 'Streamers & creators', 'Want training, a manager or a crew to stream with? Tell us about your channel.', 'Apply as a streamer', '/contact.php?topic=creator#contact-form', '#A799FF'],
        ['💼', 'Brands & partners', 'Looking for creators to work with, or a partner for an event? Let’s talk.', 'Work with us', '/contact.php?topic=partner#contact-form', '#38BDF8'],
        ['👪', 'Parents & guardians', 'Your child wants to stream with us? Ask us anything first.', 'Ask a question', '/contact.php?topic=parent#contact-form', '#34D399'],
        ['🎓', 'Students & interns', 'Learn by doing in the joint internship with Izar Connect.', 'See the internship', '/izar-connect.php', '#FB923C'],
    ];
    foreach ($doors as [$icon, $title, $text, $cta, $url, $color]): ?>
      <li class="door" style="--ch: <?= $color ?>">
        <span class="door-icon" aria-hidden="true"><?= $icon ?></span>
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($text) ?></p>
        <a href="<?= $url ?>"><?= htmlspecialchars($cta) ?> <span aria-hidden="true">→</span></a>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- SPARK TO SHINE: the idea behind Kutitap in three stages, on a night sky -->
<section class="shine-band" aria-labelledby="shine-heading">
  <div class="stars" aria-hidden="true"><?= str_repeat('<i></i>', 14) ?></div>
  <p class="eyebrow">How a creator grows</p>
  <h2 id="shine-heading">From spark to shine</h2>
  <ol class="shine-steps">
    <li class="shine-step">
      <span class="shine-icon shine-spark" aria-hidden="true">✧</span>
      <h3>Spark</h3>
      <p>You go live for the first time. A few people stay. Something clicks.</p>
    </li>
    <li class="shine-step">
      <span class="shine-icon shine-star" aria-hidden="true">✦</span>
      <h3>Star</h3>
      <p>With training and a team behind you, your stream finds its voice and its regulars.</p>
    </li>
    <li class="shine-step">
      <span class="shine-icon shine-group" aria-hidden="true"><i>✦</i><i>✦</i><i>✦</i></span>
      <h3>Constellation</h3>
      <p>You shine alongside other creators, and help the next spark find its way.</p>
    </li>
  </ol>
  <blockquote class="shine-quote">
    <p>“Every big star started as a small twinkle.”</p>
  </blockquote>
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
        <span>Pool parties, an open stage and long dinners. The next one is in the works.</span>
      </span>
    </a>
  </div>
</section>

<div class="star-divider" aria-hidden="true"><span>✦</span><span>✧</span><span>✦</span></div>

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

<?php require __DIR__ . '/includes/stay-in-loop.php'; ?>
<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
