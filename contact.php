<?php
$pageTitle = 'Contact';
$pageDescription = 'Sign up for a workshop, volunteer, or get in touch with Kutitap.';
require __DIR__ . '/includes/header.php';
?>
<!-- PLACEHOLDER text on this page: owner to approve -->

<div class="page-header">
  <h1>Contact us</h1>
  <p>Want to join a workshop, volunteer, or partner with us? Send us a message and we'll reply within a few days.</p>
</div>

<section aria-labelledby="form-heading">
  <h2 id="form-heading">Send a message</h2>

  <!-- Layout only. In Hour 4 we add PHP validation, a CSRF token,
       a honeypot spam trap and sending. Until then the form does nothing. -->
  <form class="form" method="post" action="/contact.php">
    <div class="form-field">
      <label for="name">Your name</label>
      <input type="text" id="name" name="name" autocomplete="name" required>
    </div>

    <div class="form-field">
      <label for="email">Email address</label>
      <input type="email" id="email" name="email" autocomplete="email" required>
    </div>

    <div class="form-field">
      <label for="message">Message</label>
      <textarea id="message" name="message" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Send message</button>
  </form>
</section>

<section aria-labelledby="other-ways">
  <h2 id="other-ways">Other ways to reach us</h2>
  <!-- PLACEHOLDER: real email and social links -->
  <p>Email: <a href="mailto:hello@example.com">hello@example.com</a></p>
  <p>Facebook: <a href="https://facebook.com/" rel="noopener">facebook.com/kutitap</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
