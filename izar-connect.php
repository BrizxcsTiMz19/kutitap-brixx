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

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> IZAR Connect</p>
  <h1>One hub, many stars</h1>
  <p>Izar Connect links Kutitap with its partner organisations, and it’s home to the Izar Connect Institute:
     Kutitap’s internships and training.</p>
</div>

<!-- HUB: the Izar Connect family as tiles around a central hub -->
<section aria-labelledby="family-heading">
  <div class="hub">
    <div class="hub-center">
      <p class="hub-badge" aria-hidden="true">✦ IZAR</p>
      <h2 id="family-heading">The Izar Connect family</h2>
      <p>Three organisations and one shared internship, all reachable from one hub.</p>
      <a class="btn btn-primary" href="<?= $izar['home'] ?>" target="_blank" rel="noopener">Visit Izar Connect ↗<?= $newTab ?></a>
    </div>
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

<section class="split" aria-labelledby="institute">
  <div>
    <p class="eyebrow">Izar Connect Institute</p>
    <h2 id="institute">Kutitap’s home for internships</h2>
    <p>Kutitap’s internships and training are run together with Izar Connect, through the Izar Connect Institute.
       Interns join one shared programme with Terraland Europe and Tinig UK.</p>
  </div>
  <div class="highlight">
    <h3>3 restaurants, 1 kitchen</h3>
    <p>The joint internship works like three restaurants sharing one kitchen: the three organisations share one internship programme, so everyone gets more for less.</p>
  </div>
</section>

<section aria-labelledby="joint-internship">
  <p class="eyebrow">The Joint Internship Program</p>
  <h2 id="joint-internship">Terraland Europe × Kutitap Collective × Tinig UK</h2>
  <ul class="check-list">
    <li>Open to everyone, and run mainly online: you work remotely.</li>
    <li>Real projects across marketing, websites, e-commerce, administration, research and customer relationships.</li>
    <li><strong>It is unpaid</strong> (no financial compensation). It’s for experience and professional growth.</li>
    <li>You need your own computer or laptop and an internet connection.</li>
  </ul>

  <h3>Internship tracks</h3>
  <div class="card-grid">
    <article class="card"><h4>Marketing</h4><p>Grow brand visibility and engagement.</p></article>
    <article class="card"><h4>Website</h4><p>Build and look after the website: the central hub for online services.</p></article>
    <article class="card"><h4>Administration, Research &amp; Finance</h4><p>Keep communication flowing and research and process data on time.</p></article>
    <article class="card"><h4>Graphic &amp; Design</h4><p>Design projects for digital and print.</p></article>
    <article class="card"><h4>Customer Relationship Management</h4><p>Run the CRM system for customer interactions and data.</p></article>
    <article class="card"><h4>E-Commerce</h4><p>Help expand online presence and sales.</p></article>
  </div>
  <p><a class="tap-link" href="<?= $izar['program'] ?>" target="_blank" rel="noopener">Full track details and job descriptions ↗<?= $newTab ?></a></p>
</section>

<section aria-labelledby="who-can-apply">
  <p class="eyebrow">Who can apply?</p>
  <h2 id="who-can-apply">Before you apply</h2>
  <ul class="check-list">
    <li>Your university must allow virtual (online) internships.</li>
    <li>You can commit to <strong>at least 8 weeks</strong>.</li>
    <li>You’re flexible with your schedule, and you pass an assessment and an interview.</li>
    <li><strong>Working hours (Manila time):</strong> Tuesday to Friday, 8 hours from 8 PM; Saturday, 5 hours from 5 PM. Sunday and Monday off.</li>
    <li>You have a computer for video meetings, internet, basic software like MS Office, and a phone that runs WhatsApp, Viber and Telegram.</li>
  </ul>
  <p class="note">Some universities have their own arrangement: check the full eligibility page before applying.</p>
  <p><a class="tap-link" href="<?= $izar['eligibility'] ?>" target="_blank" rel="noopener">Full eligibility criteria ↗<?= $newTab ?></a></p>
</section>

<div class="cta-band">
  <p class="eyebrow">How to apply</p>
  <h2>Ready to join the internship?</h2>
  <p>Read the programme information and eligibility first, then fill in the application form on Izar Connect.</p>
  <div class="btn-group">
    <a class="btn btn-primary" href="<?= $izar['apply'] ?>" target="_blank" rel="noopener">Apply on Izar Connect ↗<?= $newTab ?></a>
    <a href="<?= $izar['internship'] ?>" target="_blank" rel="noopener">View the joint internship ↗<?= $newTab ?></a>
  </div>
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
