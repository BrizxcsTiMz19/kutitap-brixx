<?php
$pageTitle = 'About Us';
$pageDescription = 'Who we are: Kutitap Collective is your guide and partner in the digital world, helping live streamers and content creators shine.';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/services-list.php';
require __DIR__ . '/includes/initiatives-list.php';
?>
<!-- Text from the Kutitap Collective site: owner to approve before launch -->

<div class="page-header">
  <h1>Your guide and partner in the digital world.</h1>
  <p>Kutitap Collective is a registered organisation helping people grow in the digital space, with a special focus on live streamers and content creators.</p>
</div>

<section class="split" aria-labelledby="who-are-we">
  <div>
    <p class="eyebrow">Who are we?</p>
    <h2 id="who-are-we">Kutitap Collective is legit.</h2>
    <p>We’re registered in the Philippines, certified to spread good vibes and digital know-how, and we’ve been helping peeps level up their digital game for over a year.</p>
    <p>Whatever the name, our mission is simple: to be your guide and partner in this wild, wonderful digital journey and leadership training.</p>
    <p class="tagline">Basta, one goal lang talaga: tulungan ka.</p>
  </div>
  <div class="definition">
    <p class="word">Kutitap</p>
    <p class="say">ku·ti·tap · Filipino · “to twinkle”</p>
    <p>We look for the spark in every creator, then help it shine with skills, support and opportunities.</p>
  </div>
</section>

<section aria-labelledby="at-a-glance">
  <p class="eyebrow">At a glance</p>
  <h2 id="at-a-glance">Five ways we help, many faces, one heart.</h2>
  <div class="card-grid">
    <div class="card">
      <h3>What we do</h3>
      <ol>
        <?php foreach (SERVICES as $i => $service): ?>
          <li><a href="/services.php#service-<?= sprintf('%02d', $i + 1) ?>"><?= htmlspecialchars($service['label']) ?></a></li>
        <?php endforeach; ?>
      </ol>
    </div>
    <div class="card">
      <h3>Our many faces (but one heart)</h3>
      <ol>
        <?php foreach (INITIATIVES as $i => $initiative): ?>
          <li><a href="/initiatives.php#initiative-<?= $i + 1 ?>"><?= htmlspecialchars($initiative['name']) ?></a></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<section aria-labelledby="registered">
  <p class="eyebrow">Registered &amp; certified</p>
  <h2 id="registered">Officially registered in two countries.</h2>
  <ul class="trust-list">
    <li><strong>Over a year</strong> of helping creators level up their digital game.</li>
    <li><strong>Registered in the Philippines</strong> Securities and Exchange Commission (SEC)</li>
    <li><strong>Registered in the United Kingdom</strong>
      <a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">Companies House · Company no. 15636941 ↗<span class="visually-hidden"> (opens in a new tab)</span></a></li>
  </ul>
</section>

<?php require __DIR__ . '/includes/whats-next.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
