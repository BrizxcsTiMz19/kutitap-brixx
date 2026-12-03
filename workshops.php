<?php
$pageTitle = 'Workshops';
$pageDescription = 'Upcoming free workshops in coding, digital art and computer basics.';
require __DIR__ . '/includes/header.php';
?>
<!-- PLACEHOLDER text and dates on this page: owner to approve -->

<div class="page-header">
  <h1>Workshops</h1>
  <p>All workshops are free and beginner friendly. We provide the computers. Just bring yourself!</p>
</div>

<section aria-labelledby="upcoming">
  <h2 id="upcoming">Upcoming workshops</h2>
  <div class="card-grid">
    <article class="card">
      <span class="tag">Upcoming</span>
      <h3>Intro to HTML &amp; CSS</h3>
      <p class="meta"><time datetime="2026-12-12">Sat 12 Dec</time> · 1–4 pm</p>
      <p><strong>Who:</strong> ages 13+, no experience needed</p>
      <p>Build and style your very first web page.</p>
      <a class="btn btn-primary" href="/contact.php?topic=html">Sign up</a>
    </article>

    <article class="card">
      <span class="tag">Upcoming</span>
      <h3>Digital art basics</h3>
      <p class="meta"><time datetime="2026-12-19">Sat 19 Dec</time> · 1–4 pm</p>
      <p><strong>Who:</strong> ages 13+, no experience needed</p>
      <p>Create a digital poster using free design tools.</p>
      <a class="btn btn-primary" href="/contact.php?topic=art">Sign up</a>
    </article>

    <article class="card">
      <span class="tag">Upcoming</span>
      <h3>Computer basics &amp; online safety</h3>
      <p class="meta"><time datetime="2027-01-09">Sat 9 Jan</time> · 10 am–12 pm</p>
      <p><strong>Who:</strong> all ages, parents welcome</p>
      <p>Typing, email, strong passwords and spotting scams.</p>
      <a class="btn btn-primary" href="/contact.php?topic=basics">Sign up</a>
    </article>
  </div>
</section>

<section aria-labelledby="what-to-expect">
  <h2 id="what-to-expect">What to expect</h2>
  <ul>
    <li>Small groups of up to 15 students</li>
    <li>One volunteer for every 3–5 students</li>
    <li>Snacks and water provided</li>
    <li>A certificate after completing a series</li>
  </ul>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
