<?php
$pageTitle = 'Initiatives';
$pageDescription = 'Our many faces, one heart: Alliance de GTK, Izar Connect Institute, Weekend Palooza Initiative, Homing Heroes Mission, Elite Media Mentors Guild and Mother Tony Initiative.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/initiatives-list.php';
?>
<!-- Kutitap Collective information: owner to approve before launch -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> Initiatives</p>
  <h1>Six names, one team</h1>
  <p>You might know us through one of these initiatives. Whatever the name, they share the same people and the same goal.</p>
</div>

<section aria-labelledby="initiatives-heading">
  <h2 id="initiatives-heading" class="visually-hidden">Our six initiatives</h2>
  <div class="card-grid">
    <?php foreach (INITIATIVES as $i => $initiative): ?>
      <article class="card" id="initiative-<?= $i + 1 ?>">
        <span class="card-icon" aria-hidden="true">✦</span>
        <h3><?= htmlspecialchars($initiative['name']) ?></h3>
        <?php if (!empty($initiative['text'])): ?>
          <p><?= htmlspecialchars($initiative['text']) ?></p>
        <?php endif; ?>
        <?php if (!empty($initiative['link'])): ?>
          <a href="<?= htmlspecialchars($initiative['link']) ?>">Learn more<span class="visually-hidden"> about <?= htmlspecialchars($initiative['name']) ?></span> →</a>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="split" aria-labelledby="mission-heading">
  <div>
    <p class="eyebrow">Our mission</p>
    <h2 id="mission-heading">One goal, whatever the name</h2>
    <p>To be your guide and partner in this wild, wonderful digital journey and in leadership training.</p>
  </div>
  <div class="highlight">
    <p class="tagline">Basta, one goal lang talaga: tulungan ka.</p>
  </div>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
