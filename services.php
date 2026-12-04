<?php
$pageTitle = 'Services';
$pageDescription = 'Content and personal branding, creator training, talent management, events and community, and accommodation for live streamers and content creators.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/services-list.php';
?>
<!-- Text from the Kutitap Collective site: owner to approve before launch -->

<div class="page-header">
  <h1>Support at every stage of a creator’s career.</h1>
  <p>Here’s the lowdown, straight from our funky, techie, but heart-ful core.</p>
</div>

<section aria-labelledby="what-we-do">
  <p class="eyebrow">What do we do?</p>
  <h2 id="what-we-do">Five ways we help you shine.</h2>

  <nav aria-label="Services on this page">
    <ul class="pill-list">
      <?php foreach (SERVICES as $i => $service): ?>
        <li><a href="#service-<?= sprintf('%02d', $i + 1) ?>"><?= htmlspecialchars($service['label']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>

  <div class="card-grid">
    <?php foreach (SERVICES as $i => $service): $n = sprintf('%02d', $i + 1); ?>
      <article class="card" id="service-<?= $n ?>">
        <span class="num" aria-hidden="true"><?= $n ?></span>
        <p class="eyebrow"><?= htmlspecialchars($service['label']) ?></p>
        <h3><?= htmlspecialchars($service['title']) ?></h3>
        <p><?= htmlspecialchars($service['text']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section aria-labelledby="next-creator">
  <h2 id="next-creator">Want to be our next creator?</h2>
  <a class="btn btn-primary" href="/contact.php?topic=creator#contact-form">Get updates on applications</a>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
