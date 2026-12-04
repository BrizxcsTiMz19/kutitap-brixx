<?php
$pageTitle = 'IZAR Connect';
$pageDescription = 'The Izar Connect Institute: internships and training, run by Kutitap Collective with Izar Connect. Joint internship tracks, who can apply and how.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/izar-family.php';
require __DIR__ . '/includes/kutitap-data.php';

// Izar Connect's official pages (details below were taken from these; check them for the latest)
$izar = [
    'home'        => 'https://izarconnect.com/',
    'kutitap'     => 'https://izarconnect.com/kutitap/',
    'internship'  => IZAR_INTERNSHIP_URL,
    'program'     => 'https://izarconnect.com/jointinternship/internshipprogram/',
    'eligibility' => 'https://izarconnect.com/jointinternship/eligibility/',
    'apply'       => 'https://izarconnect.com/jointinternship/applynow/',
    'contact'     => 'https://izarconnect.com/jointinternship/contactpage/',
];
$newTab = '<span class="visually-hidden"> (opens izarconnect.com in a new tab)</span>';
?>
<!-- Information summarised from izarconnect.com (December 2026): owner to approve, and re-check before launch -->
<?php
// Internship tracks: [icon, name, what you do, colour]
$tracks = [
    ['📣', 'Marketing', 'Grow brand visibility and engagement.', '#F472B6'],
    ['💻', 'Website', 'Build and look after the website: the central hub for online services.', '#38BDF8'],
    ['📊', 'Administration, Research & Finance', 'Keep communication flowing and research and process data on time.', '#34D399'],
    ['🎨', 'Graphic & Design', 'Design projects for digital and print.', '#FB923C'],
    ['🤝', 'Customer Relationship Management', 'Run the CRM system for customer interactions and data.', '#A799FF'],
    ['🛒', 'E-Commerce', 'Help expand online presence and sales.', '#FFC93C'],
];

// Intern working week (Manila time): [day, start, hours]; hours 0 = day off
$week = [
    ['Mon', '', 0], ['Tue', '8 PM', 8], ['Wed', '8 PM', 8], ['Thu', '8 PM', 8],
    ['Fri', '8 PM', 8], ['Sat', '5 PM', 5], ['Sun', '', 0],
];
?>

<!-- HERO: night sky with Izar in the middle and the family in orbit -->
<section class="izar-hero" aria-labelledby="izar-heading">
  <div class="stars" aria-hidden="true"><?= str_repeat('<i></i>', 14) ?></div>
  <div class="izar-intro">
    <p class="chip chip-dark"><span aria-hidden="true">✦</span> IZAR Connect</p>
    <h1 id="izar-heading">One hub, <span class="join-glow">many stars.</span></h1>
    <p class="guide-lead">Izar Connect links Kutitap with its partner organisations, and it’s home to the
       Izar Connect Institute: Kutitap’s internships and training.</p>
    <a class="btn btn-primary" href="<?= $izar['home'] ?>" target="_blank" rel="noopener">Visit Izar Connect ↗<?= $newTab ?></a>
  </div>
  <!-- Decoration: the family in orbit (the real list is in the section below) -->
  <div class="orbit-map" aria-hidden="true">
    <span class="orbit-ring ring-1"></span>
    <span class="orbit-ring ring-2"></span>
    <span class="orbit-sun">✦<small>IZAR</small></span>
    <span class="orbit-planet planet-1" style="--tile: #34D399">Terraland<br>Europe</span>
    <span class="orbit-planet planet-2" style="--tile: #FFC93C">Kutitap</span>
    <span class="orbit-planet planet-3" style="--tile: #F472B6">Tinig UK</span>
    <span class="orbit-planet planet-4" style="--tile: #A799FF">Joint<br>Internship</span>
  </div>
</section>

<!-- HUB: the Izar Connect family as tiles -->
<section aria-labelledby="family-heading">
  <p class="eyebrow">Meet the family</p>
  <h2 id="family-heading">The Izar Connect family</h2>
  <p>Three organisations and one shared internship, all reachable from one hub.</p>
  <div class="hub">
    <div class="hub-grid">
      <?php foreach (IZAR_FAMILY as $member): ?>
        <article class="hub-tile" style="--tile: <?= $member['color'] ?>">
          <p class="hub-tag"><?= htmlspecialchars($member['tag']) ?></p>
          <h3><?= htmlspecialchars($member['name']) ?></h3>
          <p><?= htmlspecialchars($member['text']) ?></p>
          <a href="<?= htmlspecialchars($member['url']) ?>" target="_blank" rel="noopener">Visit<span class="visually-hidden"> <?= htmlspecialchars($member['name']) ?> (opens izarconnect.com in a new tab)</span> ↗</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- KUTITAP: what Kutitap runs -->
<section aria-labelledby="kutitap-world">
  <p class="eyebrow">Kutitap in the family</p>
  <h2 id="kutitap-world">Step into the Kutitap world</h2>
  <p>Kutitap is the family member for live streamers. These are our programmes:</p>
  <?php require __DIR__ . '/includes/kutitap-spaces.php'; ?>
</section>

<!-- THE KITCHEN: three organisations, one shared internship -->
<section aria-labelledby="institute">
  <p class="eyebrow">Izar Connect Institute</p>
  <h2 id="institute">Three restaurants, one kitchen</h2>
  <p>Kutitap’s internships and training run together with Izar Connect, through the Izar Connect Institute.
     It works like three restaurants sharing one kitchen: the three organisations share one internship
     programme, so everyone gets more for less.</p>
  <div class="kitchen" aria-hidden="true">
    <div class="kitchen-row">
      <span class="restaurant" style="--tile: #34D399">🏡 Terraland Europe</span>
      <span class="restaurant" style="--tile: #FFC93C">✦ Kutitap Collective</span>
      <span class="restaurant" style="--tile: #F472B6">🎙️ Tinig UK</span>
    </div>
    <span class="kitchen-lines"><i></i><i></i><i></i></span>
    <span class="kitchen-box">👩‍🍳 One kitchen: the Joint Internship Program</span>
  </div>
</section>

<section class="no-cv" aria-labelledby="joint-internship">
  <p class="eyebrow">The Joint Internship Program</p>
  <h2 id="joint-internship">Terraland Europe × Kutitap Collective × Tinig UK</h2>

  <ul class="intern-facts">
    <li><b>Remote</b><span>run mainly online</span></li>
    <li><b>8+ weeks</b><span>minimum commitment</span></li>
    <li><b>6 tracks</b><span>to choose from</span></li>
    <li><b>Unpaid</b><span>for experience and growth</span></li>
  </ul>

  <ul class="check-list">
    <li>Open to everyone, and run mainly online: you work remotely.</li>
    <li>Real projects across marketing, websites, e-commerce, administration, research and customer relationships.</li>
    <li><strong>It is unpaid</strong> (no financial compensation). It’s for experience and professional growth.</li>
    <li>You need your own computer or laptop and an internet connection.</li>
  </ul>

  <h3>Internship tracks</h3>
  <ul class="track-grid">
    <?php foreach ($tracks as [$icon, $name, $text, $color]): ?>
      <li class="track" style="--ch: <?= $color ?>">
        <span class="track-icon" aria-hidden="true"><?= $icon ?></span>
        <h4><?= htmlspecialchars($name) ?></h4>
        <p><?= htmlspecialchars($text) ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
  <p><a class="tap-link" href="<?= $izar['program'] ?>" target="_blank" rel="noopener">Full track details and job descriptions ↗<?= $newTab ?></a></p>
</section>

<section aria-labelledby="who-can-apply">
  <p class="eyebrow">Who can apply?</p>
  <h2 id="who-can-apply">Before you apply</h2>
  <ul class="check-list">
    <li>Your university must allow virtual (online) internships.</li>
    <li>You can commit to <strong>at least 8 weeks</strong>.</li>
    <li>You’re flexible with your schedule, and you pass an assessment and an interview.</li>
    <li>You have a computer for video meetings, internet, basic software like MS Office, and a phone that runs WhatsApp, Viber and Telegram.</li>
  </ul>

  <h3>An intern’s week <span class="optional">(Manila time)</span></h3>
  <ol class="week" aria-label="Working hours, Manila time">
    <?php foreach ($week as [$day, $start, $hours]): ?>
      <li class="week-day<?= $hours ? '' : ' is-off' ?>">
        <b><?= $day ?></b>
        <?php if ($hours): ?>
          <span class="week-bar" style="--h: <?= $hours ?>" aria-hidden="true"></span>
          <span><?= $hours ?> h from <?= $start ?></span>
        <?php else: ?>
          <span class="week-off">Day off</span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>

  <p class="note">Some universities have their own arrangement: check the full eligibility page before applying.</p>
  <p><a class="tap-link" href="<?= $izar['eligibility'] ?>" target="_blank" rel="noopener">Full eligibility criteria ↗<?= $newTab ?></a></p>
</section>

<div class="cta-band">
  <p class="eyebrow">How to apply</p>
  <h2>Ready to join the internship?</h2>
  <ol class="apply-steps">
    <li><a href="<?= $izar['program'] ?>" target="_blank" rel="noopener"><b>1</b> Read the programme ↗<?= $newTab ?></a></li>
    <li><a href="<?= $izar['eligibility'] ?>" target="_blank" rel="noopener"><b>2</b> Check you’re eligible ↗<?= $newTab ?></a></li>
    <li><a href="<?= $izar['apply'] ?>" target="_blank" rel="noopener"><b>3</b> Apply on Izar Connect ↗<?= $newTab ?></a></li>
  </ol>
  <p><a href="<?= $izar['internship'] ?>" target="_blank" rel="noopener">View the joint internship ↗<?= $newTab ?></a></p>
</div>

<section aria-labelledby="questions">
  <p class="eyebrow">Questions?</p>
  <h2 id="questions">Who to ask</h2>
  <div class="card-grid">
    <article class="card">
      <h3>About the internship</h3>
      <p>Applications, schedules and intern checks are handled through Izar Connect’s internship contact page.</p>
      <a href="<?= $izar['contact'] ?>" target="_blank" rel="noopener">Internship contact page ↗<?= $newTab ?></a>
    </article>
    <article class="card">
      <h3>About Kutitap</h3>
      <p>Have a question for Kutitap? Drop us an email.</p>
      <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
    </article>
    <article class="card">
      <h3>Streamer support</h3>
      <p>Not looking for an internship? See how Kutitap helps streamers grow.</p>
      <a href="/#level-up">How we help →</a>
    </article>
  </div>
  <p class="note">Internship details on this page come from izarconnect.com and may change. Izar Connect’s official pages always have the latest information.</p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
