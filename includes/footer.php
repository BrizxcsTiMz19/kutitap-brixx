</main>

<?php
// Footer links: [icon, label, address]. Addresses starting with "http" open in a new tab.
$footerColumns = [
    'Get involved' => [
        ['🎥', 'Apply as a streamer', '/contact.php?topic=creator#contact-form'],
        ['💼', 'Work with us', '/contact.php?topic=partner#contact-form'],
        ['🔔', 'Keep me updated', '/contact.php?topic=updates#contact-form'],
        ['🎓', 'Joint internship', IZAR_INTERNSHIP_URL],
    ],
    'Elsewhere' => [
        ['🛡️', 'House of GTK on Kumu', 'https://kumu.live/gtk'],
        ['🛍️', 'Mother Tony on Shopee', 'https://shopee.ph/mothertony'],
        ['🌐', 'Izar Connect', 'https://izarconnect.com/'],
    ],
];
?>
<footer class="site-footer">
  <div class="container footer-inner">
    <div class="footer-about">
      <p class="footer-brand"><span aria-hidden="true">✦</span> <?= SITE_NAME ?></p>
      <p>Helping live streamers shine, from Manila &amp; London.</p>
      <ul class="footer-cities" aria-label="Where the crew works">
        <li><b aria-hidden="true">PH</b> Manila</li>
        <li><b aria-hidden="true">UK</b> London</li>
      </ul>
      <p>Part of the <a href="/izar-connect.php">Izar Connect</a> family.</p>
      <p><a class="footer-mail" href="mailto:<?= SITE_EMAIL ?>"><span aria-hidden="true">✉️</span> <?= SITE_EMAIL ?></a></p>
    </div>

    <nav class="footer-col" aria-labelledby="footer-explore">
      <p class="footer-heading" id="footer-explore">Explore</p>
      <ul>
        <?php foreach ($navItems as $file => $label): ?>
          <li><a href="/<?= $file === 'index.php' ? '' : $file ?>"><?= htmlspecialchars($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <?php foreach ($footerColumns as $heading => $links): ?>
      <?php $headingId = 'footer-' . strtolower(str_replace(' ', '-', $heading)); ?>
      <nav class="footer-col" aria-labelledby="<?= $headingId ?>">
        <p class="footer-heading" id="<?= $headingId ?>"><?= htmlspecialchars($heading) ?></p>
        <ul>
          <?php foreach ($links as [$icon, $label, $url]): ?>
            <?php if (str_starts_with($url, 'http')): ?>
              <li><a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener"><span class="footer-icon" aria-hidden="true"><?= $icon ?></span><?= htmlspecialchars($label) ?> ↗<span class="visually-hidden"> (opens in a new tab)</span></a></li>
            <?php else: ?>
              <li><a href="<?= htmlspecialchars($url) ?>"><span class="footer-icon" aria-hidden="true"><?= $icon ?></span><?= htmlspecialchars($label) ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </nav>
    <?php endforeach; ?>

    <div class="copyright">
      <p>Registered with the SEC (Philippines) and Companies House (UK, no. 15636941).</p>
      <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. · <a href="/privacy.php">Your details &amp; privacy</a></p>
    </div>
  </div>
  <!-- Decoration: a giant outlined wordmark along the bottom (drawn by CSS from data-word) -->
  <p class="footer-word" data-word="kutitap" aria-hidden="true"></p>
</footer>

<!-- defer: download in the background, run after the page is ready -->
<script src="<?= asset('assets/js/main.js') ?>" defer></script>
</body>
</html>
