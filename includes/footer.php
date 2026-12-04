
</main>

<footer class="site-footer">
  <div class="container footer-inner">
    <div>
      <p class="footer-brand"><span aria-hidden="true">✦</span> <?= SITE_NAME ?></p>
      <p>Helping live streamers shine, from Manila &amp; London.</p>
      <p>Part of the <a href="/izar-connect.php">Izar Connect</a> family.</p>
    </div>

    <nav aria-label="Footer">
      <ul>
        <?php foreach ($navItems as $file => $label): ?>
          <li><a href="/<?= $file === 'index.php' ? '' : $file ?>"><?= htmlspecialchars($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <p>
      <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a> ·
      <a href="<?= IZAR_INTERNSHIP_URL ?>" target="_blank" rel="noopener">Joint internship ↗<span class="visually-hidden"> (opens in a new tab)</span></a>
    </p>

    <p class="copyright">
      Registered with the SEC (Philippines) and Companies House (UK, no. 15636941).
      &copy; <?= date('Y') ?> <?= SITE_NAME ?>.
    </p>
  </div>
</footer>

<!-- defer: download in the background, run after the page is ready -->
<script src="<?= asset('assets/js/main.js') ?>" defer></script>
</body>
</html>
