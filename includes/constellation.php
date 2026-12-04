<?php
// The six initiatives as a constellation: stars joined by lines.
// The picture is decoration only (aria-hidden); the list underneath has the names.
// Needs includes/initiatives-list.php loaded first.
$stars = [[40, 92], [140, 40], [250, 104], [350, 30], [460, 88], [560, 44]];
?>
<div class="constellation">
  <svg viewBox="0 0 600 140" aria-hidden="true" focusable="false">
    <?php for ($i = 0; $i < count($stars) - 1; $i++): ?>
      <line x1="<?= $stars[$i][0] ?>" y1="<?= $stars[$i][1] ?>"
            x2="<?= $stars[$i + 1][0] ?>" y2="<?= $stars[$i + 1][1] ?>" pathLength="1"/>
    <?php endfor; ?>
    <?php foreach ($stars as $n => [$x, $y]): ?>
      <circle class="halo" cx="<?= $x ?>" cy="<?= $y ?>" r="10" style="--n: <?= $n ?>"/>
      <circle cx="<?= $x ?>" cy="<?= $y ?>" r="4.5" style="--n: <?= $n ?>"/>
    <?php endforeach; ?>
  </svg>
  <ol>
    <?php foreach (INITIATIVES as $i => $initiative): ?>
      <li><a href="/initiatives.php#initiative-<?= $i + 1 ?>"><?= htmlspecialchars($initiative['name']) ?></a></li>
    <?php endforeach; ?>
  </ol>
</div>
