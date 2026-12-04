<?php
$pageTitle = 'Your details';
$pageDescription = 'How Kutitap Collective handles the details you send through the website: what we collect, why, and how to ask us to delete them.';
require __DIR__ . '/includes/header.php';

// "Privacy facts" label in the hero: [what, how many, note]
$privacyFacts = [
    ['Ads', '0', ''],
    ['Tracking pixels', '0', ''],
    ['Analytics scripts', '0', ''],
    ['Outside font services', '0', 'our fonts live on this site'],
    ['Cookies', '1', 'a security cookie for the form'],
    ['Details sold', '0', 'never'],
];

// What the form asks for: [icon, field, note]
$collected = [
    ['👤', 'Your name', ''],
    ['✉️', 'Email address', ''],
    ['🏷️', 'What it’s about', ''],
    ['🎥', 'Your stream', 'only if you choose to tell us'],
    ['💬', 'Your message', ''],
];

// Ask-us buttons: [icon, title, what it does, email subject]
$requests = [
    ['📄', 'Get a copy', 'See everything we hold about you.', 'Privacy request: a copy of my details'],
    ['✏️', 'Fix something', 'Change anything that’s wrong.', 'Privacy request: correct my details'],
    ['🗑️', 'Delete it all', 'We remove your details from our inbox.', 'Privacy request: delete my details'],
];
?>
<!-- Plain-language privacy note. Owner to approve (and add a lawyer-checked policy if needed) before launch -->

<!-- HERO: night sky with a "Privacy facts" label, like the facts panel on a snack -->
<section class="privacy-hero" aria-labelledby="privacy-heading">
  <div class="stars" aria-hidden="true"><?= str_repeat('<i></i>', 14) ?></div>
  <div class="privacy-intro">
    <p class="chip chip-dark"><span aria-hidden="true">✦</span> Privacy</p>
    <h1 id="privacy-heading">Your details, <span class="join-glow">in plain words.</span></h1>
    <p class="guide-lead">What this website collects, what we do with it, and how to ask us to delete it.
       No legal maze, just the facts.</p>
  </div>
  <div class="facts-label">
    <p class="facts-title">Privacy Facts</p>
    <p class="facts-serving">Per visit to this website</p>
    <dl>
      <?php foreach ($privacyFacts as [$what, $count, $note]): ?>
        <div>
          <dt><?= $what ?><?php if ($note): ?> <small><?= $note ?></small><?php endif; ?></dt>
          <dd><?= $count ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </div>
</section>

<section aria-labelledby="collect-heading">
  <p class="eyebrow">What we collect</p>
  <h2 id="collect-heading">Only what you type into the form</h2>
  <p>Everything comes from the <a href="/contact.php#contact-form">message form</a>. Nothing else is collected in the background.</p>
  <div class="collect-split">
    <div class="collect-box">
      <p class="collect-tag">✓ We ask for</p>
      <ul class="field-chips">
        <?php foreach ($collected as [$icon, $field, $note]): ?>
          <li><span aria-hidden="true"><?= $icon ?></span> <?= $field ?><?php if ($note): ?> <small>(<?= $note ?>)</small><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="collect-box is-never">
      <p class="collect-tag">✕ We never ask for</p>
      <ul class="field-chips">
        <li><span aria-hidden="true">🔑</span> Passwords</li>
        <li><span aria-hidden="true">💳</span> Payment details</li>
        <li><span aria-hidden="true">🪪</span> ID documents</li>
      </ul>
    </div>
  </div>
</section>

<section aria-labelledby="use-heading">
  <p class="eyebrow">What we do with it</p>
  <h2 id="use-heading">From your screen to our reply</h2>
  <ol class="trip" aria-label="Where your message goes">
    <li><span class="trip-icon" aria-hidden="true">📝</span><b>You send it</b><span>from the form on our contact page</span></li>
    <li><span class="trip-icon" aria-hidden="true">📥</span><b>Our inbox</b><span>only the Kutitap team reads it</span></li>
    <li><span class="trip-icon" aria-hidden="true">💌</span><b>We reply</b><span>to the email address you gave</span></li>
  </ol>
  <ul class="check-list">
    <li>We use your details to reply to you, and nothing else.</li>
    <li>If you choose “Keep me updated”, we email you news about events and applications. Ask us to stop at any time.</li>
    <li>We don’t sell or share your details for advertising.</li>
    <li>When the form sends from our site, it’s delivered to our inbox by a form service (Formspree), which handles it for us only.
        If your email app opens instead, the message goes from your own email account, straight to us.</li>
  </ul>
</section>

<section aria-labelledby="cookies-heading">
  <div class="cookie-card">
    <span class="cookie" aria-hidden="true">🍪</span>
    <div>
      <p class="eyebrow">Cookies and tracking</p>
      <h2 id="cookies-heading">Just one cookie, and it’s not a snoop</h2>
      <p>The site sets one small security cookie when you open the message form. It proves the form was sent from our page,
         and it isn’t used to follow you around. Our fonts are stored on this site, so no font service sees your visit.</p>
      <ul class="no-badges">
        <li>No ads</li>
        <li>No tracking pixels</li>
        <li>No analytics scripts</li>
      </ul>
    </div>
  </div>
</section>

<section aria-labelledby="rights-heading">
  <p class="eyebrow">Your choice</p>
  <h2 id="rights-heading">Seeing, changing or deleting your details</h2>
  <p>Email <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a> and tell us what you’d like. Or tap one of these to start the email for you:</p>
  <ul class="request-grid">
    <?php foreach ($requests as [$icon, $title, $text, $subject]): ?>
      <li>
        <a class="request" href="mailto:<?= SITE_EMAIL ?>?subject=<?= rawurlencode($subject) ?>">
          <span class="request-icon" aria-hidden="true"><?= $icon ?></span>
          <b><?= $title ?></b>
          <span><?= $text ?></span>
          <span class="request-go">Start the email <span aria-hidden="true">→</span></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
  <p class="note">Kutitap Collective is registered in the Philippines (SEC) and in England and Wales as
     Kutitap Collective Limited, company no. 15636941.</p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
