<?php
// The five Kutitap spaces as a constellation: stars joined by lines.
// The picture is decoration only (aria-hidden); the list underneath has the names.
// Needs includes/izar-family.php loaded first.
$stars = [[50, 90], [175, 38], [300, 100], [425, 34], [550, 84]];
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
    <?php foreach (KUTITAP_SPACES as $space): ?>
      <li><a href="#<?= $space['id'] ?>"><?= htmlspecialchars($space['name']) ?></a></li>
    <?php endforeach; ?>
  </ol>
</div>
