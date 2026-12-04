<?php
// "The Kutitap world": tiles for Kutitap's spaces on Izar Connect.
// Needs includes/izar-family.php loaded first.
?>
<div class="space-grid">
  <?php foreach (KUTITAP_SPACES as $space): ?>
    <article class="space-card">
      <span class="space-icon" aria-hidden="true"><?= $space['icon'] ?></span>
      <div>
        <h3><?= htmlspecialchars($space['name']) ?></h3>
        <p><?= htmlspecialchars($space['text']) ?></p>
        <a href="<?= htmlspecialchars($space['url']) ?>" target="_blank" rel="noopener">Enter<span class="visually-hidden"> <?= htmlspecialchars($space['name']) ?> (opens izarconnect.com in a new tab)</span> ↗</a>
      </div>
    </article>
  <?php endforeach; ?>
</div>
