<?php
// "Stay in the loop": a quick email sign-up, shown on Home, Programmes and Events.
// It sends the email address to the contact form (topic "Just keep me updated"),
// where the visitor adds their name and confirms. Nothing is saved from this box itself.
?>
<section class="loop-band" aria-labelledby="loop-heading">
  <div class="loop-text">
    <p class="loop-eyebrow"><span aria-hidden="true">🔔</span> Stay in the loop</p>
    <h2 id="loop-heading">Catch the next <span class="loop-twinkle">twinkle.</span></h2>
    <p>Leave your email and we’ll tell you first when something’s on. No spam, just Kutitap news.</p>
    <ul class="loop-perks">
      <li>🎮 Tournament dates</li>
      <li>🌴 Palooza news</li>
      <li>🎥 Open applications</li>
    </ul>
  </div>

  <form class="loop-form" method="get" action="/contact.php#contact-form">
    <input type="hidden" name="topic" value="updates">
    <label for="loop-email">Your email address</label>
    <div class="loop-row">
      <input type="email" id="loop-email" name="email" autocomplete="email" required
             maxlength="254" placeholder="you@example.com">
      <button type="submit" class="btn btn-dark">Keep me posted <span aria-hidden="true">✦</span></button>
    </div>
    <p class="loop-note">Next you’ll add your name and confirm. We only email you about Kutitap.
       <a href="/privacy.php">Privacy</a></p>
  </form>
</section>
