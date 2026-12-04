<?php
// Services as a game-style "level up" path: LV 1 to LV 5 joined by an XP bar.
// The bar fills when the list scrolls into view (main.js adds "is-visible").
// Needs includes/kutitap-data.php loaded first.
?>
<ol class="levels">
  <?php foreach (SERVICES as $s): ?>
    <li class="level" style="--lv: <?= $s['lv'] ?>">
      <span class="level-badge" aria-hidden="true"><?= $s['icon'] ?></span>
      <p class="level-no">LV <?= $s['lv'] ?></p>
      <h3><?= htmlspecialchars($s['title']) ?></h3>
      <p><?= htmlspecialchars($s['text']) ?></p>
    </li>
  <?php endforeach; ?>
</ol>
