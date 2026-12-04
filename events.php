<?php
$pageTitle = 'Events';
$pageDescription = 'Kutitap events: Lakas ng Lima, our Mobile Legends tournament for teams of five, and Weekend Palooza, our creators’ getaway in Tarlac.';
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

// "On this page" pills: [label, colour]. The bar sticks under the header and lights up as you scroll.
$jumps = [
    'lakas-ng-lima'  => ['🎮 Lakas ng Lima', '#34D399'],
    'lnl-join'       => ['How to join', '#34D399'],
    'lnl-prizes'     => ['Prizes', '#34D399'],
    'lnl-rules'      => ['Rules', '#34D399'],
    'palooza'        => ['🌴 Weekend Palooza', '#FFC93C'],
    'palooza-agenda' => ['2025 agenda', '#FFC93C'],
    'open-stage'     => ['Open stage', '#FFC93C'],
];

// Mobile Legends roles for the "line-up" picture (decoration)
$roles = [['🛡️', 'Tank'], ['⚔️', 'Fighter'], ['🗡️', 'Assassin'], ['🔮', 'Mage'], ['🏹', 'Marksman']];
?>
<!-- Events: our own wording. Owner to confirm dates, prizes and rules before launch -->

<!-- HERO: night sky with two event "posters" -->
<section class="events-hero" aria-labelledby="events-heading">
  <div class="stars" aria-hidden="true"><?= str_repeat('<i></i>', 14) ?></div>
  <div class="events-intro">
    <p class="chip chip-dark"><span aria-hidden="true">✦</span> Events</p>
    <h1 id="events-heading">Off the stream, <span class="join-glow">into the arena.</span></h1>
    <p class="guide-lead">Tournaments to compete in and weekends to unwind. Here’s what Kutitap runs, and what’s coming up next.</p>
  </div>
  <ul class="posters">
    <li>
      <a class="poster poster-arena" href="#lakas-ng-lima">
        <span class="poster-tag">Tournament · Online</span>
        <span class="poster-big" aria-hidden="true">5v5</span>
        <strong>Lakas ng Lima</strong>
        <span class="poster-when">Next season: TBA</span>
      </a>
    </li>
    <li>
      <a class="poster poster-sun" href="#palooza">
        <span class="poster-tag">Getaway · In person</span>
        <span class="poster-big" aria-hidden="true">🌴☀️</span>
        <strong>Weekend Palooza</strong>
        <span class="poster-when">Next one: TBA</span>
      </a>
    </li>
  </ul>
</section>

<nav class="channel-bar" aria-label="On this page">
  <ul>
    <?php foreach ($jumps as $id => [$label, $color]): ?>
      <li style="--ch: <?= $color ?>"><a href="#<?= $id ?>"><?= $label ?></a></li>
    <?php endforeach; ?>
  </ul>
</nav>

<!-- LAKAS NG LIMA -->
<section class="event" id="lakas-ng-lima" aria-labelledby="lnl-heading" style="--ch: #34D399">
  <div class="arena-banner" aria-hidden="true">
    <div class="arena-title">
      <span class="arena-game">Mobile Legends: Bang Bang</span>
      <span class="arena-vs">5 <i>vs</i> 5</span>
    </div>
    <ol class="lineup">
      <?php foreach ($roles as [$icon, $role]): ?>
        <li><span class="lineup-slot"><?= $icon ?></span><?= $role ?></li>
      <?php endforeach; ?>
      <li class="lineup-sub"><span class="lineup-slot">+1</span>Sub</li>
    </ol>
  </div>

  <div class="event-head">
    <div>
      <p class="eyebrow">Tournament <span class="status-pill">Next season: TBA</span></p>
      <h2 id="lnl-heading">Lakas ng Lima</h2>
      <p>“Lakas ng lima” means “the strength of five”: one for every hero on a Mobile Legends team.
         Kutitap runs it with House of GTK, and it brings streamers, players and fans into the same arena.</p>
      <div class="btn-group">
        <?php [$howLabel, $howUrl] = LAKAS_NG_LIMA['links'][0]; ?>
        <a class="btn btn-primary" href="<?= htmlspecialchars($howUrl) ?>" target="_blank" rel="noopener">Register your team ↗<span class="visually-hidden"> (opens in a new tab)</span></a>
        <a class="btn btn-outline" href="#lnl-rules">Read the rules</a>
      </div>
    </div>
    <dl class="scoreboard">
      <?php foreach (LAKAS_NG_LIMA['facts'] as [$label, $value]): ?>
        <div><dt><?= htmlspecialchars($label) ?></dt><dd><?= htmlspecialchars($value) ?></dd></div>
      <?php endforeach; ?>
    </dl>
  </div>

  <div class="join-grid">
    <div>
      <h3 id="lnl-join">How to join</h3>
      <ol class="quest">
        <?php foreach (LAKAS_NG_LIMA['steps'] as $i => [$title, $text]): ?>
          <li>
            <span class="quest-no" aria-hidden="true"><?= $i + 1 ?></span>
            <div><strong><?= htmlspecialchars($title) ?></strong><p><?= htmlspecialchars($text) ?></p></div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
    <aside class="ready-card" aria-labelledby="ready-heading">
      <p class="ready-tag" aria-hidden="true">Captain’s checklist</p>
      <h3 id="ready-heading">Got your five?</h3>
      <p>Have these ready before the captain registers:</p>
      <ul class="check-list">
        <?php foreach (LAKAS_NG_LIMA['ready'] as $item): ?>
          <li><?= htmlspecialchars($item) ?></li>
        <?php endforeach; ?>
      </ul>
    </aside>
  </div>

  <h3 id="lnl-prizes">Prizes</h3>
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
  <p class="note">💸 <?= htmlspecialchars(LAKAS_NG_LIMA['payout']) ?></p>

  <h3 id="lnl-rules">House rules</h3>
  <ol class="rule-grid">
    <?php foreach (LAKAS_NG_LIMA['rules'] as [$title, $text]): ?>
      <li class="rule">
        <strong><?= htmlspecialchars($title) ?></strong>
        <p><?= htmlspecialchars($text) ?></p>
      </li>
    <?php endforeach; ?>
  </ol>

  <ul class="link-row">
    <?php foreach (LAKAS_NG_LIMA['links'] as [$label, $url]): ?>
      <li><?= eventLink($label, $url) ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- WEEKEND PALOOZA -->
<section class="event no-cv" id="palooza" aria-labelledby="wp-heading" style="--ch: #FFC93C">
  <div class="postcard" aria-hidden="true">
    <div class="postcard-front">
      <span class="postcard-greet">Greetings from</span>
      <span class="postcard-name">Weekend Palooza</span>
      <span class="postcard-scene">🌴 🏊 🎤 🌙</span>
    </div>
    <div class="postcard-back">
      <span class="postcard-stamp">✦<small>KUTITAP</small></span>
      <span class="postcard-postmark">BAMBAN · TARLAC<br>FEB 2025</span>
      <span class="postcard-lines"><i></i><i></i><i></i></span>
    </div>
  </div>

  <div class="event-head">
    <div>
      <p class="eyebrow">Getaway <span class="status-pill">Next one: TBA</span></p>
      <h2 id="wp-heading">Weekend Palooza</h2>
      <p>Streaming can be a solo job. Palooza is the opposite: a weekend off-screen with the Kutitap crew and friends,
         with pool parties, performances, games and dinners that go on a bit too long.
         It’s invitation-only, and has run twice so far.</p>
    </div>
    <dl class="scoreboard">
      <?php foreach (PALOOZA['facts'] as [$label, $value]): ?>
        <div><dt><?= htmlspecialchars($label) ?></dt><dd><?= htmlspecialchars($value) ?></dd></div>
      <?php endforeach; ?>
    </dl>
  </div>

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
        <span><?= htmlspecialchars(PALOOZA['venue']) ?>.</span>
      </span>
    </div>
  </div>

  <!-- Agenda: day tabs. Without JavaScript every day simply shows, one after another. -->
  <h3 id="palooza-agenda">How the 2025 weekend went</h3>
  <div class="agenda" data-tabs>
    <div class="agenda-tabs" role="tablist" aria-label="Palooza 2025 days" hidden>
      <?php foreach (PALOOZA['agenda'] as $i => $day): ?>
        <button type="button" role="tab" id="day-tab-<?= $i ?>" aria-controls="day-<?= $i ?>"
                aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" <?= $i === 0 ? '' : 'tabindex="-1"' ?>>
          <b><?= $day['day'] ?></b> <?= $day['date'] ?>
        </button>
      <?php endforeach; ?>
    </div>
    <?php foreach (PALOOZA['agenda'] as $i => $day): ?>
      <div class="agenda-day" id="day-<?= $i ?>" role="tabpanel" aria-labelledby="day-tab-<?= $i ?>">
        <p class="agenda-date"><?= $day['day'] ?> <?= $day['date'] ?> 2025</p>
        <h4><?= htmlspecialchars($day['title']) ?></h4>
        <ol class="timeline">
          <?php foreach ($day['items'] as [$time, $what]): ?>
            <li><span class="timeline-time"><?= htmlspecialchars($time) ?></span> <?= htmlspecialchars($what) ?></li>
          <?php endforeach; ?>
        </ol>
      </div>
    <?php endforeach; ?>
  </div>
  <p class="note">Full 2025 programme: <?= eventLink('Palooza agenda on Izar Connect', 'https://izarconnect.com/kutitap/palooza/agenda/') ?></p>

  <h3 id="open-stage">The open stage</h3>
  <p>Every Palooza has a stage that’s open to anyone with something to share. Some of what we’ve seen:</p>
  <ul class="act-chips">
    <?php foreach (PALOOZA['acts'] as $act): ?>
      <li><?= htmlspecialchars($act) ?></li>
    <?php endforeach; ?>
  </ul>
  <p><a href="/contact.php?topic=space#contact-form">Want to perform, help out or hear when the next one is announced? Message us →</a></p>
</section>

<?php require __DIR__ . '/includes/stay-in-loop.php'; ?>
<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
