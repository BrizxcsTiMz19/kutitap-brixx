<?php
// ============================================================
// contact.php: contact form with server-side validation.
//
// Security steps (each is marked SECURITY below):
//   1. CSRF token: proves the form was sent from OUR page
//   2. Honeypot: a hidden field that only spam bots fill in
//   3. Server-side validation: never trust what the browser sends
//   4. Header-injection guard: no line breaks in name/email
//   5. htmlspecialchars() on every value we print back
//   6. Post/Redirect/Get: refreshing won't send the message twice
// ============================================================

session_start();
$config = require __DIR__ . '/includes/load-config.php';

// Allowed choices for "What is it about?" (key => label).
// The server only accepts these keys, whatever the browser sends.
$topics = [
    'html'      => 'Workshop: Intro to HTML & CSS',
    'art'       => 'Workshop: Digital art basics',
    'basics'    => 'Workshop: Computer basics & online safety',
    'volunteer' => 'I want to volunteer',
    'other'     => 'Something else',
];

// Length limits
const MAX_NAME    = 100;
const MAX_MESSAGE = 3000;

// SECURITY 1: create one CSRF token per visitor session.
// random_bytes() gives unguessable values; a spammer's own form can't know it.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];        // field name => error message
$old    = [          // values to put back in the form if there are errors
    'name'    => '',
    'email'   => '',
    'topic'   => $_GET['topic'] ?? '',   // pre-select from workshops.php links
    'message' => '',
];
$sendFailed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // trim() removes spaces at the start/end. "?? ''" avoids warnings if a field is missing.
    $old['name']    = trim($_POST['name'] ?? '');
    $old['email']   = trim($_POST['email'] ?? '');
    $old['topic']   = $_POST['topic'] ?? '';
    $old['message'] = trim($_POST['message'] ?? '');

    // SECURITY 1: check the token. hash_equals() compares safely (no timing leaks).
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $errors['form'] = 'Your session expired. Please try sending the form again.';
    }

    // SECURITY 2: honeypot. Real people never see the "website" field.
    // If it has a value, a bot filled it in: pretend it worked, but send nothing.
    if (!empty($_POST['website'])) {
        $_SESSION['flash'] = 'Thank you! Your message has been sent.';
        header('Location: /contact.php');
        exit;
    }

    // SECURITY 3: validate every field on the server.
    if ($old['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($old['name']) > MAX_NAME) {
        $errors['name'] = 'Name must be ' . MAX_NAME . ' characters or fewer.';
    }

    if ($old['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address, like name@example.com.';
    }

    if (!is_string($old['topic']) || !array_key_exists($old['topic'], $topics)) {
        $errors['topic'] = 'Please choose what your message is about.';
    }

    if ($old['message'] === '') {
        $errors['message'] = 'Please write a message.';
    } elseif (mb_strlen($old['message']) > MAX_MESSAGE) {
        $errors['message'] = 'Message must be ' . MAX_MESSAGE . ' characters or fewer.';
    }

    // SECURITY 4: line breaks in name/email could add extra email headers
    // (e.g. a hidden "Bcc:" to send spam through us). Refuse them.
    if (preg_match('/[\r\n]/', $old['name'] . $old['email'])) {
        $errors['form'] = 'Your name or email contains characters that are not allowed.';
    }

    // No errors: deliver the message
    if (!$errors) {
        $sent = deliverMessage($config, [
            'time'    => date('c'),
            'name'    => $old['name'],
            'email'   => $old['email'],
            'topic'   => $topics[$old['topic']],
            'message' => $old['message'],
            'ip'      => $_SERVER['REMOTE_ADDR'] ?? '',
        ]);

        if ($sent) {
            // SECURITY 6: Post/Redirect/Get. Store the thank-you note in the session,
            // redirect, and show it once. Refreshing the page won't resend the form.
            $_SESSION['flash'] = 'Thank you! Your message has been sent. We will reply within a few days.';
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // fresh token for next time
            header('Location: /contact.php');
            exit;
        }
        $sendFailed = true;
    }
}

// Show the thank-you message once, then forget it
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);


/**
 * Sends or saves the message depending on config 'mail_mode'.
 * Returns true if it worked.
 */
function deliverMessage(array $config, array $msg): bool
{
    if (($config['mail_mode'] ?? 'file') === 'mail') {
        $subject = 'Kutitap website: ' . $msg['topic'];
        $body    = "Name: {$msg['name']}\nEmail: {$msg['email']}\nTopic: {$msg['topic']}\n\n{$msg['message']}\n";
        $headers = [
            'From'         => $config['mail_from'],
            'Reply-To'     => $msg['email'],   // safe: validated and checked for line breaks
            'Content-Type' => 'text/plain; charset=UTF-8',
        ];
        return mail($config['mail_to'], $subject, $body, $headers);
    }

    // 'file' mode: save one JSON line per message
    $dir = $config['messages_dir'] ?? __DIR__ . '/messages';
    if (!is_dir($dir) && !mkdir($dir, 0750, true)) {
        return false;
    }
    // Block browsers from opening the folder (Apache hosts such as InfinityFree)
    if (!is_file("$dir/.htaccess")) {
        file_put_contents("$dir/.htaccess", "Require all denied\n");
    }
    $line = json_encode($msg, JSON_UNESCAPED_UNICODE) . "\n";
    return file_put_contents("$dir/messages.log", $line, FILE_APPEND | LOCK_EX) !== false;
}

/** Short helper: escape a value for safe HTML output (SECURITY 5). */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}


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

  <?php if ($flash): ?>
    <div class="alert alert-success" role="status"><?= e($flash) ?></div>
  <?php endif; ?>

  <?php if ($sendFailed): ?>
    <div class="alert alert-error" role="alert">Sorry, your message could not be sent. Please try again later or email us directly.</div>
  <?php elseif ($errors): ?>
    <div class="alert alert-error" role="alert">
      <?= isset($errors['form']) ? e($errors['form']) : 'Please fix the highlighted fields below.' ?>
    </div>
  <?php endif; ?>

  <!-- novalidate: we show our own error messages (PHP now, JavaScript in Hour 4 step 4) -->
  <form class="form" id="contact-form" method="post" action="/contact.php" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

    <!-- SECURITY 2: honeypot. Hidden from people and screen readers; bots fill it in. -->
    <div class="hp-field" aria-hidden="true">
      <label for="website">Leave this empty</label>
      <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="form-field">
      <label for="name">Your name</label>
      <input type="text" id="name" name="name" autocomplete="name" required
             maxlength="<?= MAX_NAME ?>" value="<?= e($old['name']) ?>"
             <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>>
      <?php if (isset($errors['name'])): ?>
        <p class="form-error" id="name-error"><?= e($errors['name']) ?></p>
      <?php endif; ?>
    </div>

    <div class="form-field">
      <label for="email">Email address</label>
      <input type="email" id="email" name="email" autocomplete="email" required
             value="<?= e($old['email']) ?>"
             <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>>
      <?php if (isset($errors['email'])): ?>
        <p class="form-error" id="email-error"><?= e($errors['email']) ?></p>
      <?php endif; ?>
    </div>

    <div class="form-field">
      <label for="topic">What is it about?</label>
      <select id="topic" name="topic" required
              <?= isset($errors['topic']) ? 'aria-invalid="true" aria-describedby="topic-error"' : '' ?>>
        <option value="">Choose one…</option>
        <?php foreach ($topics as $key => $label): ?>
          <option value="<?= e($key) ?>" <?= $old['topic'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['topic'])): ?>
        <p class="form-error" id="topic-error"><?= e($errors['topic']) ?></p>
      <?php endif; ?>
    </div>

    <div class="form-field">
      <label for="message">Message</label>
      <textarea id="message" name="message" required maxlength="<?= MAX_MESSAGE ?>"
                <?= isset($errors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : '' ?>><?= e($old['message']) ?></textarea>
      <?php if (isset($errors['message'])): ?>
        <p class="form-error" id="message-error"><?= e($errors['message']) ?></p>
      <?php endif; ?>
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
