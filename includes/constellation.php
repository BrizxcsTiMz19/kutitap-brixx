<?php
// Kutitap's programmes as a constellation: one star each, joined by lines.
// Star positions are worked out from how many there are, so adding one just works.
// The picture is decoration only (aria-hidden); the list underneath has the names.
// Needs includes/kutitap-data.php loaded first.
$count = count(KUTITAP_PROGRAMMES);
$stars = [];
for ($i = 0; $i < $count; $i++) {
    $x = (int) round(60 + $i * (480 / max(1, $count - 1)));   // spread across 60..540
    $y = $i % 2 === 0 ? 92 : 38;                              // zig-zag up and down
    $stars[] = [$x, $y];
}
?>
<div class="constellation">
  <svg viewBox="0 0 600 140" aria-hidden="true" focusable="false">
    <?php for ($i = 0; $i < $count - 1; $i++): ?>
      <line x1="<?= $stars[$i][0] ?>" y1="<?= $stars[$i][1] ?>"
            x2="<?= $stars[$i + 1][0] ?>" y2="<?= $stars[$i + 1][1] ?>" pathLength="1"/>
    <?php endfor; ?>
    <?php foreach ($stars as $n => [$x, $y]): ?>
      <circle class="halo" cx="<?= $x ?>" cy="<?= $y ?>" r="10" style="--n: <?= $n ?>"/>
      <circle cx="<?= $x ?>" cy="<?= $y ?>" r="4.5" style="--n: <?= $n ?>"/>
    <?php endforeach; ?>
  </svg>
  <ol>
    <?php foreach (KUTITAP_PROGRAMMES as $space): ?>
      <li><a href="#<?= $space['id'] ?>"><?= htmlspecialchars($space['name']) ?></a></li>
    <?php endforeach; ?>
  </ol>
</div>
