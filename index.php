<?php
$pageTitle = 'Home';
$pageDescription = 'Free coding, digital art and computer skills workshops for young people.';
require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/header.php';
?>
<!-- PLACEHOLDER text on this page: owner to approve -->

<section class="hero">
  <h1>Learn. Create. Shine.</h1>
  <p>Free coding, digital art and computer skills workshops for young people. No experience needed, just bring your curiosity.</p>
  <div class="btn-group">
    <a class="btn btn-primary" href="/workshops.php">Join a workshop</a>
    <a class="btn btn-outline" href="/contact.php">Volunteer</a>
  </div>
</section>

<section aria-labelledby="what-we-do">
  <h2 id="what-we-do">What we do</h2>
  <div class="card-grid">
    <article class="card">
      <div class="card-icon" aria-hidden="true">💻</div>
      <h3>Coding</h3>
      <p>Build your first website with HTML, CSS and a little JavaScript.</p>
    </article>
    <article class="card">
      <div class="card-icon" aria-hidden="true">🎨</div>
      <h3>Digital art</h3>
      <p>Draw, design and edit images using free tools.</p>
    </article>
    <article class="card">
      <div class="card-icon" aria-hidden="true">🖱️</div>
      <h3>Computer basics</h3>
      <p>Typing, email, online safety and getting the most from your phone or PC.</p>
    </article>
  </div>
</section>

<section aria-labelledby="latest-news">
  <h2 id="latest-news">Latest news</h2>
  <!-- The 3 newest items from data/news.json -->
  <?php $latestNews = getNews(3); ?>
  <?php if ($latestNews): ?>
    <ul class="news-list">
      <?php foreach ($latestNews as $item): ?>
        <li>
          <p class="meta"><time datetime="<?= htmlspecialchars($item['date']) ?>"><?= formatNewsDate($item['date']) ?></time></p>
          <h3><?= htmlspecialchars($item['title']) ?></h3>
          <p><?= htmlspecialchars($item['summary'] ?? '') ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>No news yet. Check back soon!</p>
  <?php endif; ?>
  <a class="btn btn-outline" href="/news.php">See all news →</a>
</section>

<div class="cta-band">
  <h2>Want to help?</h2>
  <p>Teach, mentor or help set up a session. Every bit of help makes a young person shine.</p>
  <a class="btn btn-primary" href="/contact.php">Volunteer with us</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
