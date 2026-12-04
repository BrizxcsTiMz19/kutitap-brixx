<?php
$pageTitle = 'Services';
$pageDescription = 'Content and personal branding, creator training, talent management, events and community, and accommodation for live streamers and content creators.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/services-list.php';
?>
<!-- Kutitap Collective information: owner to approve before launch -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> Services</p>
  <h1>Support at every stage of your creator career</h1>
  <p>From your first stream to your first big brand deal: here’s how Kutitap helps.</p>
  <nav aria-label="Services on this page">
    <ul class="pill-list">
      <?php foreach (SERVICES as $i => $service): ?>
        <li><a href="#service-<?= sprintf('%02d', $i + 1) ?>"><?= htmlspecialchars($service['label']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
</div>

<section aria-labelledby="services-heading">
  <h2 id="services-heading" class="visually-hidden">Our five services</h2>
  <div class="card-grid">
    <?php foreach (SERVICES as $i => $service): ?>
      <article class="card" id="service-<?= sprintf('%02d', $i + 1) ?>">
        <span class="card-icon" aria-hidden="true"><?= $service['icon'] ?></span>
        <p class="label"><?= htmlspecialchars($service['label']) ?></p>
        <h3><?= htmlspecialchars($service['title']) ?></h3>
        <p><?= htmlspecialchars($service['text']) ?></p>
      </article>
    <?php endforeach; ?>
    <article class="card highlight">
      <h3>Not sure where to start?</h3>
      <p>Send us a message and tell us where you are in your creator journey.</p>
      <a class="btn btn-secondary" href="/contact.php?topic=creator#contact-form">Talk to us</a>
    </article>
  </div>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
