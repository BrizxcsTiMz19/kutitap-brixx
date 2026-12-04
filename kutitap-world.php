<?php
$pageTitle = 'Programmes';
$pageDescription = 'Kutitap’s six programmes: Alliance de GTK, Izar Connect Institute, Weekend Palooza, Homing Heroes Mission, Elite Media Mentors Guild and Mother Tony’s Store.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/kutitap-data.php';

// Links that start with "/" stay on this site; the rest open in a new tab
function programmeLink(string $label, string $url, string $name): string
{
    $label = htmlspecialchars($label);
    if (str_starts_with($url, '/')) {
        return '<a href="' . htmlspecialchars($url) . '">' . $label . ' →</a>';
    }
    return '<a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener">' . $label
         . ' ↗<span class="visually-hidden"> (' . htmlspecialchars($name) . ', opens in a new tab)</span></a>';
}

// "I want to…" goals, each pointing at the programme that fits (by id)
$goals = [
    ['alliance-de-gtk',        'grow my stream with a crew behind me'],
    ['izar-connect-institute', 'learn real skills on real projects'],
    ['weekend-palooza',        'meet other creators off-screen'],
    ['homing-heroes',          'have support when the stream ends'],
    ['elite-media-mentors',    'get media-ready with a mentor'],
    ['mother-tony',            'shop something fun'],
];
$byId = array_column(KUTITAP_PROGRAMMES, null, 'id');
?>
<!-- Programmes: our own wording. Owner to approve before launch -->

<!-- HERO: a TV guide on a night sky. The remote's buttons jump to each channel. -->
<section class="guide-hero" aria-labelledby="guide-heading">
  <div class="stars" aria-hidden="true"><?= str_repeat('<i></i>', 14) ?></div>
  <div class="guide-intro">
    <p class="chip chip-dark"><span aria-hidden="true">✦</span> Programmes</p>
    <h1 id="guide-heading">Six channels, <span class="join-glow">one crew.</span></h1>
    <p class="guide-lead">Kutitap works under a few different names. Each one does a different job for creators,
       and the same team runs them all. Pick a channel to tune in.</p>
  </div>
  <nav class="remote" aria-label="Jump to a programme">
    <p class="remote-label" aria-hidden="true"><span class="remote-led"></span> Kutitap remote</p>
    <ul>
      <?php foreach (KUTITAP_PROGRAMMES as $n => $p): ?>
        <li style="--ch: <?= $p['color'] ?>">
          <a href="#<?= $p['id'] ?>">
            <span class="remote-no" aria-hidden="true"><?= sprintf('%02d', $n + 1) ?></span>
            <span class="remote-icon" aria-hidden="true"><?= $p['icon'] ?></span>
            <span class="remote-name"><?= htmlspecialchars($p['name']) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
</section>

<!-- GOALS: "I want to…" -->
<section class="no-cv" aria-labelledby="goals-heading">
  <p class="eyebrow">Not sure where to start?</p>
  <h2 id="goals-heading">I want to…</h2>
  <ul class="goal-grid">
    <?php foreach ($goals as [$id, $goal]): $p = $byId[$id]; ?>
      <li class="goal" style="--ch: <?= $p['color'] ?>">
        <a href="#<?= $id ?>">
          <span class="goal-text">…<?= htmlspecialchars($goal) ?></span>
          <span class="goal-answer"><span aria-hidden="true"><?= $p['icon'] ?></span> <?= htmlspecialchars($p['name']) ?> <span aria-hidden="true">→</span></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- Channel switcher: sticks under the header while you scroll; main.js lights up the current channel -->
<nav class="channel-bar" aria-label="Programmes on this page">
  <ul>
    <?php foreach (KUTITAP_PROGRAMMES as $n => $p): ?>
      <li style="--ch: <?= $p['color'] ?>"><a href="#<?= $p['id'] ?>"><span aria-hidden="true"><?= $p['icon'] ?></span> <?= htmlspecialchars($p['name']) ?></a></li>
    <?php endforeach; ?>
  </ul>
</nav>

<?php foreach (KUTITAP_PROGRAMMES as $n => $p): ?>
  <section class="feature" id="<?= $p['id'] ?>" aria-labelledby="<?= $p['id'] ?>-heading">
    <div class="tv" style="--ch: <?= $p['color'] ?>" aria-hidden="true">
      <div class="feature-screen">
        <span class="channel-no">CH <?= sprintf('%02d', $n + 1) ?></span>
        <span class="on-air">ON AIR</span>
        <span class="feature-icon"><?= $p['icon'] ?></span>
        <span class="tv-caption"><?= htmlspecialchars($p['name']) ?></span>
        <span class="channel-kind"><?= htmlspecialchars($p['kind']) ?></span>
      </div>
      <span class="tv-stand"></span>
    </div>
    <div>
      <p class="eyebrow">CH <?= sprintf('%02d', $n + 1) ?> · <?= htmlspecialchars($p['kind']) ?></p>
      <h2 id="<?= $p['id'] ?>-heading"><?= htmlspecialchars($p['name']) ?></h2>
      <?php if (!empty($p['facts'])): ?>
        <dl class="fact-chips" style="--ch: <?= $p['color'] ?>">
          <?php foreach ($p['facts'] as [$label, $value]): ?>
            <div><dt><?= htmlspecialchars($label) ?></dt><dd><?= htmlspecialchars($value) ?></dd></div>
          <?php endforeach; ?>
        </dl>
      <?php endif; ?>
      <p><?= htmlspecialchars($p['more']) ?></p>

      <?php if (!empty($p['list'])): ?>
        <ul class="check-list">
          <?php foreach ($p['list'] as $item): ?>
            <li><?= htmlspecialchars($item) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <ul class="link-row">
        <?php foreach ($p['links'] as [$label, $url]): ?>
          <li><?= programmeLink($label, $url, $p['name']) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
<?php endforeach; ?>

<!-- UP NEXT: like the "coming up next" card between TV shows -->
<section class="up-next" aria-labelledby="soon-heading">
  <p class="up-next-tag"><span class="remote-led" aria-hidden="true"></span> Up next on Kutitap</p>
  <h2 id="soon-heading">Kutitap flyers and brochures</h2>
  <p>Printable guides about our programmes are on the way. Want one when they’re ready?
     <a href="/contact.php?topic=updates#contact-form">Get a heads-up →</a></p>
</section>

<?php require __DIR__ . '/includes/stay-in-loop.php'; ?>
<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
