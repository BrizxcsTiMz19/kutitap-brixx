<?php
$pageTitle = 'News';
$pageDescription = 'News and events from Kutitap.';
require __DIR__ . '/includes/header.php';
?>
<!-- PLACEHOLDER news items: in Hour 4 this list is loaded from data/news.json -->

<div class="page-header">
  <h1>News &amp; events</h1>
  <p>What we've been up to, and what's coming next.</p>
</div>

<section aria-label="News items">
  <ul class="news-list">
    <li>
      <p class="meta"><time datetime="2026-12-01">1 December 2026</time></p>
      <h2>December workshops are open</h2>
      <p>Sign up for HTML basics on 12 December and digital art on 19 December. Places are limited to 15 per class.</p>
    </li>
    <li>
      <p class="meta"><time datetime="2026-11-15">15 November 2026</time></p>
      <h2>Thank you, volunteers!</h2>
      <p>Twelve volunteers helped 40 students at our November sessions. Thank you for your time and patience.</p>
    </li>
    <li>
      <p class="meta"><time datetime="2026-10-20">20 October 2026</time></p>
      <h2>New laptops donated</h2>
      <p>A local business donated five laptops, so more students can join each class.</p>
    </li>
  </ul>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
