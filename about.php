<?php
$pageTitle = 'About Us';
$pageDescription = 'Who we are: Kutitap Collective is your guide and partner in the digital world, helping live streamers and content creators shine.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/services-list.php';
require __DIR__ . '/includes/initiatives-list.php';
?>
<!-- Kutitap Collective information: owner to approve before launch -->

<div class="page-header">
  <p class="chip"><span aria-hidden="true">✦</span> About Kutitap Collective</p>
  <h1>Helping creators grow in the digital space</h1>
  <p>Kutitap Collective is a registered organisation with a special focus on live streamers and content creators.</p>
</div>

<section class="split" aria-labelledby="story-heading">
  <div>
    <p class="eyebrow">Who we are</p>
    <h2 id="story-heading">Legit, and here for you</h2>
    <p>We’re registered in the Philippines, certified to spread good vibes and digital know-how, and we’ve been helping
       peeps level up their digital game for over a year.</p>
    <p>Whatever name you know us by, our mission is simple: to be your guide and partner in this wild, wonderful
       digital journey and in leadership training.</p>
    <p class="tagline">Basta, one goal lang talaga: tulungan ka.</p>
  </div>
  <div class="highlight">
    <h3>Why “Kutitap”?</h3>
    <p><em>Kutitap</em> (ku·ti·tap) is Filipino for “to twinkle”. We look for the spark in every creator,
       then help it shine with skills, support and opportunities.</p>
  </div>
</section>

<section aria-labelledby="facts-heading">
  <p class="eyebrow">Registered &amp; certified</p>
  <h2 id="facts-heading">Officially registered in two countries</h2>
  <ul class="fact-panel">
    <li><strong>Over a year</strong> of helping creators level up their digital game</li>
    <li><strong>Philippines</strong> Securities and Exchange Commission (SEC)</li>
    <li><strong>United Kingdom</strong>
      <a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">Companies House · Company no. 15636941 ↗<span class="visually-hidden"> (opens in a new tab)</span></a></li>
  </ul>
</section>

<section aria-labelledby="glance-heading">
  <p class="eyebrow">At a glance</p>
  <h2 id="glance-heading">What we do and who we are</h2>
  <div class="card-grid">
    <div class="card">
      <h3>Our services</h3>
      <ul class="check-list">
        <?php foreach (SERVICES as $i => $service): ?>
          <li><a href="/services.php#service-<?= sprintf('%02d', $i + 1) ?>"><?= htmlspecialchars($service['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="card">
      <h3>Our initiatives</h3>
      <ul class="check-list">
        <?php foreach (INITIATIVES as $i => $initiative): ?>
          <li><a href="/initiatives.php#initiative-<?= $i + 1 ?>"><?= htmlspecialchars($initiative['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="card">
      <h3>Internships</h3>
      <p>Our internships and training run with Izar Connect, through the Izar Connect Institute.</p>
      <a href="/izar-connect.php">About IZAR Connect →</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
