<?php
$pageTitle = 'News';
$pageDescription = 'News and events from Kutitap.';
require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/header.php';

$allNews = getNews();   // every item, newest first
?>
<div class="page-header">
  <h1>News &amp; events</h1>
  <p>What we've been up to, and what's coming next.</p>
</div>

<section aria-label="News items">
  <?php if ($allNews): ?>
    <ul class="news-list">
      <?php foreach ($allNews as $item): ?>
        <li>
          <p class="meta"><time datetime="<?= htmlspecialchars($item['date']) ?>"><?= formatNewsDate($item['date']) ?></time></p>
          <h2><?= htmlspecialchars($item['title']) ?></h2>
          <p><?= htmlspecialchars($item['body'] ?? $item['summary'] ?? '') ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>No news yet. Check back soon!</p>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
