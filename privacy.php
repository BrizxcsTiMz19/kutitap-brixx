<?php
$pageTitle = 'Your details';
$pageDescription = 'How Kutitap Collective handles the details you send through the website: what we collect, why, and how to ask us to delete them.';
require __DIR__ . '/includes/header.php';
?>
<!-- Plain-language privacy note. Owner to approve (and add a lawyer-checked policy if needed) before launch -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> Privacy</p>
  <h1>Your details, in plain words</h1>
  <p>What this website collects, what we do with it, and how to ask us to delete it.</p>
</div>

<section aria-labelledby="collect-heading">
  <h2 id="collect-heading">What we collect</h2>
  <p>Only what you type into the <a href="/contact.php#contact-form">message form</a>:</p>
  <ul class="check-list">
    <li>your name and email address</li>
    <li>what your message is about</li>
    <li>if you choose to tell us: where you stream, what you stream and a link to your channel</li>
    <li>your message</li>
  </ul>
  <p>We don’t ask for passwords, payment details or ID through this website.</p>
</section>

<section aria-labelledby="use-heading">
  <h2 id="use-heading">What we do with it</h2>
  <ul class="check-list">
    <li>We use your details to reply to you, and nothing else.</li>
    <li>If you choose “Just keep me updated”, we email you news about events and applications. Ask us to stop at any time.</li>
    <li>Only the Kutitap team reads your message. We don’t sell or share your details for advertising.</li>
    <li>The form is delivered to our inbox by a form service (Formspree), which handles it for us only.</li>
  </ul>
</section>

<section aria-labelledby="cookies-heading">
  <h2 id="cookies-heading">Cookies and tracking</h2>
  <p>The site sets one small security cookie when you open the message form. It proves the form was sent from our page,
     and it isn’t used to follow you around. There are no ads, no tracking pixels and no analytics scripts.
     Our fonts are stored on this site, so no font service sees your visit.</p>
</section>

<section aria-labelledby="rights-heading">
  <h2 id="rights-heading">Seeing, changing or deleting your details</h2>
  <p>Email <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a> and tell us what you’d like:
     a copy of what we hold, a correction, or for us to delete it.</p>
  <p class="note">Kutitap Collective is registered in the Philippines (SEC) and in England and Wales as
     Kutitap Collective Limited, company no. 15636941.</p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
