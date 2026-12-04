<?php
$pageTitle = 'Events';
$pageDescription = 'Kutitap events: Lakas ng Lima, our Mobile Legends tournament for teams of five, and Weekend Palooza, our creators’ getaway.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/kutitap-data.php';

// External link with a hidden "(opens in a new tab)" for screen readers
function eventLink(string $label, string $url): string
{
    return '<a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener">' . htmlspecialchars($label)
         . ' ↗<span class="visually-hidden"> (opens in a new tab)</span></a>';
}

// Podium order on screen: 2nd, 1st, 3rd (the winner stands in the middle)
$prizes = LAKAS_NG_LIMA['prizes'];
$podium = [$prizes[1], $prizes[0], $prizes[2]];
$fourth = $prizes[3];
?>
<!-- Events: our own wording. Owner to confirm dates, prizes and rules before launch -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> Events</p>
  <h1>Off the stream, into the arena</h1>
  <p>Tournaments to compete in and weekends to unwind. Here’s what Kutitap runs, and what’s coming up next.</p>
</div>

<!-- LAKAS NG LIMA -->
<section class="event" id="lakas-ng-lima" aria-labelledby="lnl-heading" style="--ch: #34D399">
  <div class="event-head">
    <div>
      <p class="eyebrow">Tournament</p>
      <h2 id="lnl-heading">Lakas ng Lima</h2>
      <p>“Lakas ng lima” means “the strength of five”: one for every hero on a Mobile Legends team.
         Kutitap runs it with House of GTK, and it brings streamers, players and fans into the same arena.</p>
    </div>
    <dl class="scoreboard">
      <?php foreach (LAKAS_NG_LIMA['facts'] as [$label, $value]): ?>
        <div><dt><?= htmlspecialchars($label) ?></dt><dd><?= htmlspecialchars($value) ?></dd></div>
      <?php endforeach; ?>
    </dl>
  </div>

  <h3>How to join</h3>
  <ol class="quest">
    <?php foreach (LAKAS_NG_LIMA['steps'] as $i => [$title, $text]): ?>
      <li>
        <span class="quest-no" aria-hidden="true"><?= $i + 1 ?></span>
        <div><strong><?= htmlspecialchars($title) ?></strong><p><?= htmlspecialchars($text) ?></p></div>
      </li>
    <?php endforeach; ?>
  </ol>

  <h3>Prizes</h3>
  <ol class="podium" aria-label="Prizes, first to third place">
    <?php foreach ($podium as $p): ?>
      <li class="podium-step podium-<?= $p['place'] ?>" value="<?= $p['place'] ?>">
        <span class="podium-amount"><?= $p['amount'] ?></span>
        <span class="podium-note"><?= htmlspecialchars($p['note']) ?></span>
        <span class="podium-block"><span class="podium-place"><?= htmlspecialchars($p['label']) ?></span></span>
      </li>
    <?php endforeach; ?>
  </ol>
  <p class="podium-extra"><strong><?= htmlspecialchars($fourth['label']) ?>:</strong> <?= $fourth['amount'] ?> <?= htmlspecialchars($fourth['note']) ?></p>

  <h3>House rules</h3>
  <ul class="check-list">
    <?php foreach (LAKAS_NG_LIMA['rules'] as $rule): ?>
      <li><?= htmlspecialchars($rule) ?></li>
    <?php endforeach; ?>
  </ul>

  <ul class="link-row">
    <?php foreach (LAKAS_NG_LIMA['links'] as [$label, $url]): ?>
      <li><?= eventLink($label, $url) ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- WEEKEND PALOOZA -->
<section class="event" id="palooza" aria-labelledby="wp-heading" style="--ch: #FFC93C">
  <p class="eyebrow">Getaway</p>
  <h2 id="wp-heading">Weekend Palooza</h2>
  <p>Streaming can be a solo job. Palooza is the opposite: a weekend off-screen with the Kutitap crew and friends,
     with performances, games and dinners that go on a bit too long.</p>

  <div class="ticket-row">
    <div class="ticket ticket-static" style="--ch: #FFC93C">
      <span class="ticket-date" aria-hidden="true"><b>TBA</b>Next one</span>
      <span class="ticket-body">
        <span class="ticket-kind">Coming soon</span>
        <strong>Weekend Palooza, next edition</strong>
        <span>Somewhere in the Philippines. Date and venue to be announced.</span>
      </span>
    </div>
    <div class="ticket ticket-static ticket-past" style="--ch: #A799FF">
      <span class="ticket-date" aria-hidden="true"><b>8–10</b>Feb 2025</span>
      <span class="ticket-body">
        <span class="ticket-kind">Last edition</span>
        <strong>Weekend Palooza 2025</strong>
        <span>A farm resort in Bamban, Tarlac. <?= eventLink('See the 2025 agenda', 'https://izarconnect.com/kutitap/palooza/agenda/') ?></span>
      </span>
    </div>
  </div>
  <p><a href="/contact.php?topic=space#contact-form">Want to hear when the next one is announced? Message us →</a></p>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
