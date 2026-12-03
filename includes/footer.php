</main>

<footer class="site-footer">
  <div class="container footer-inner">
    <p class="footer-brand"><span aria-hidden="true">★</span> kutitap</p>

    <nav aria-label="Footer">
      <ul>
        <?php foreach ($navItems as $file => $label): ?>
          <li><a href="/<?= $file === 'index.php' ? '' : $file ?>"><?= htmlspecialchars($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <!-- PLACEHOLDER: replace with the real email and social links -->
    <p>
      <a href="mailto:hello@example.com">hello@example.com</a> ·
      <a href="https://facebook.com/" rel="noopener">Facebook</a>
    </p>

    <p class="copyright">&copy; <?= date('Y') ?> kutitap. All rights reserved.</p>
  </div>
</footer>

<!-- defer: download in the background, run after the page is ready -->
<script src="<?= asset('assets/js/main.js') ?>" defer></script>
</body>
</html>
