<?php
$pageTitle = 'Home';
$pageDescription = 'Free coding, digital art and computer skills workshops for young people.';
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
  <!-- Static for now. In Hour 4 this list is loaded from data/news.json -->
  <ul class="news-list">
    <li>
      <p class="meta"><time datetime="2026-12-01">1 December 2026</time></p>
      <h3>December workshops are open</h3>
      <p>Sign up for HTML basics and digital art this month.</p>
    </li>
    <li>
      <p class="meta"><time datetime="2026-11-15">15 November 2026</time></p>
      <h3>Thank you, volunteers!</h3>
      <p>Twelve volunteers helped 40 students at our November sessions.</p>
    </li>
    <li>
      <p class="meta"><time datetime="2026-10-20">20 October 2026</time></p>
      <h3>New laptops donated</h3>
      <p>A local business donated five laptops for our classes.</p>
    </li>
  </ul>
  <a class="btn btn-outline" href="/news.php">See all news →</a>
</section>

<div class="cta-band">
  <h2>Want to help?</h2>
  <p>Teach, mentor or help set up a session. Every bit of help makes a young person shine.</p>
  <a class="btn btn-primary" href="/contact.php">Volunteer with us</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
