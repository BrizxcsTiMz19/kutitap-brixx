<?php
// "Channel guide": one tile per Kutitap programme, styled like a stream screen.
// Each tile links to its section on kutitap-world.php.
// Needs includes/kutitap-data.php loaded first.
?>
<ul class="channel-grid">
  <?php foreach (KUTITAP_PROGRAMMES as $n => $space): ?>
    <li class="channel" style="--ch: <?= $space['color'] ?>">
      <div class="channel-screen" aria-hidden="true">
        <span class="channel-no">CH <?= sprintf('%02d', $n + 1) ?></span>
        <span class="channel-icon"><?= $space['icon'] ?></span>
        <span class="channel-kind"><?= htmlspecialchars($space['kind']) ?></span>
      </div>
      <div class="channel-body">
        <h3><?= htmlspecialchars($space['name']) ?></h3>
        <p><?= htmlspecialchars($space['text']) ?></p>
        <a href="/kutitap-world.php#<?= $space['id'] ?>">Tune in<span class="visually-hidden"> to <?= htmlspecialchars($space['name']) ?></span> →</a>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
