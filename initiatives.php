<?php
$pageTitle = 'Initiatives';
$pageDescription = 'Our many faces, one heart: Alliance de GTK, Izar Connect Institute, Weekend Palooza Initiative, Homing Heroes Mission, Elite Media Mentors Guild and Mother Tony Initiative.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/initiatives-list.php';
?>
<!-- Text from the Kutitap Collective site: owner to approve before launch -->

<div class="page-header">
  <h1>Many names, one mission.</h1>
  <p>You might know us through one of these initiatives. Whatever the name, they share one team and one goal.</p>
</div>

<section aria-labelledby="many-faces">
  <p class="eyebrow">Our many faces (but one heart)</p>
  <h2 id="many-faces">You might know us as…</h2>
  <div class="card-grid">
    <?php foreach (INITIATIVES as $i => $initiative): ?>
      <article class="card" id="initiative-<?= $i + 1 ?>">
        <span class="num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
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

<section aria-labelledby="our-mission">
  <p class="eyebrow">One team, one goal</p>
  <h2 id="our-mission">Our mission</h2>
  <p>Whatever the name, our mission is simple: to be your guide and partner in this wild, wonderful digital journey and leadership training.</p>
  <p class="tagline">Basta, one goal lang talaga: tulungan ka.</p>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
