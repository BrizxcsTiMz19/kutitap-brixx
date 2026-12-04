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
//   7. Rate limit: one message per minute from the same address
//   8. Protected session cookie (HttpOnly, SameSite, Secure)
// ============================================================

require_once __DIR__ . '/includes/init.php';
$config = require __DIR__ . '/includes/load-config.php';

// Vercel forgets saved files between visits, so messages (and the session
// and rate-limit records) can't be kept there. On Vercel the page shows a
// notice and an email link instead of the form. Everywhere else the form works.
$formAvailable = !ON_VERCEL;

if ($formAvailable) {
    // SECURITY 8: protect the session cookie BEFORE session_start() (review fix #4)
    //   httponly - JavaScript can't read the cookie (protects it if a script is ever injected)
    //   samesite - the browser won't send it with forms posted from other sites (extra CSRF defence)
    //   secure   - only sent over HTTPS (switched on automatically on the live site)
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,          // until the browser closes
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Allowed choices for "What is it about?" (key => label).
// The server only accepts these keys, whatever the browser sends.
$topics = [
    'html'      => 'Workshop: Intro to HTML & CSS',
    'art'       => 'Workshop: Digital art basics',
    'basics'    => 'Workshop: Computer basics & online safety',
    'volunteer' => 'I want to volunteer',
    'other'     => 'Something else',
];

// Limits
const MAX_NAME     = 100;
const MAX_MESSAGE  = 3000;
const WAIT_SECONDS = 60;     // minimum time between messages from one address

// Where saved messages and the rate-limit record are kept.
// On the live site, set 'messages_dir' in config.php to a folder OUTSIDE htdocs (review fix #2).
$messagesDir = $config['messages_dir'] ?? __DIR__ . '/messages';

// SECURITY 1: create one CSRF token per visitor session.
if ($formAvailable && empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];        // field name => error message
$old    = [          // values to put back in the form if there are errors
    'name'    => '',
    'email'   => '',
    'topic'   => textValue($_GET, 'topic'),   // pre-select from workshops.php links
    'message' => '',
];
$sendFailed = false;

if ($formAvailable && $_SERVER['REQUEST_METHOD'] === 'POST') {

    // textValue() always gives back a string, even if someone sends a list
    // like name[]=x. That used to crash trim() with a Fatal error (review fix #1).
    $old['name']    = trim(textValue($_POST, 'name'));
    $old['email']   = trim(textValue($_POST, 'email'));
    $old['topic']   = textValue($_POST, 'topic');
    $old['message'] = trim(textValue($_POST, 'message'));

    // SECURITY 1: check the token. hash_equals() compares safely (no timing leaks).
    if (!hash_equals($_SESSION['csrf_token'], textValue($_POST, 'csrf_token'))) {
        $errors['form'] = 'Your session expired. Please try sending the form again.';
    }

    // SECURITY 2: honeypot. Real people never see this field.
    // Its name doesn't look like anything browsers autofill (review fix #8).
    // If it has a value, a bot filled it in: pretend it worked, but send nothing.
    if (textValue($_POST, 'kt_hp_field') !== '') {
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

    if (!array_key_exists($old['topic'], $topics)) {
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

    // SECURITY 7: rate limit (review fix #3). Checked last, so people still
    // see their field errors first.
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (!$errors && secondsSinceLastMessage($messagesDir, $ip) < WAIT_SECONDS) {
        $errors['form'] = 'You just sent a message. Please wait a minute before sending another.';
    }

    // No errors: deliver the message
    if (!$errors) {
        $sent = deliverMessage($config, $messagesDir, [
            'time'    => date('c'),
            'name'    => $old['name'],
            'email'   => $old['email'],
            'topic'   => $topics[$old['topic']],
            'message' => $old['message'],
            'ip'      => $ip,
        ]);

        if ($sent) {
            recordMessageTime($messagesDir, $ip);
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


// ------------------------------------------------------------
// Helper functions
// ------------------------------------------------------------

/** Returns $source[$key] if it is plain text, otherwise '' (review fix #1). */
function textValue(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? $value : '';
}

/**
 * Makes sure the private folder exists and is locked against browsers.
 * Two locks (review fixes #2 and #9):
 *   - .htaccess for both new (2.4) and old (2.2) Apache
 *   - the files we save end in .php and start with an exit line, so even a server
 *     that ignores .htaccess runs them as PHP and shows nothing.
 */
function preparePrivateDir(string $dir): bool
{
    if (!is_dir($dir) && !mkdir($dir, 0750, true)) {
        return false;
    }
    $rules = "# Block browsers from this folder. PHP can still read and write it.\n"
           . "<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n"
           . "<IfModule !mod_authz_core.c>\n  Order allow,deny\n  Deny from all\n</IfModule>\n";
    if (!is_file("$dir/.htaccess") || file_get_contents("$dir/.htaccess") !== $rules) {
        file_put_contents("$dir/.htaccess", $rules);
    }
    return true;
}

/** Appends one line to a protected .php data file, adding the exit line first if new. */
function appendPrivateLine(string $file, string $line): bool
{
    if (!is_file($file)) {
        $guard = "<?php http_response_code(404); exit; ?>\n";
        if (file_put_contents($file, $guard, LOCK_EX) === false) {
            return false;
        }
    }
    return file_put_contents($file, $line . "\n", FILE_APPEND | LOCK_EX) !== false;
}

/** How many seconds since this IP address last sent a message (a big number if never). */
function secondsSinceLastMessage(string $dir, string $ip): int
{
    $file = "$dir/rate-limit.php";
    if (!is_file($file)) {
        return PHP_INT_MAX;
    }
    $times = readRateFile($file);
    $key = hash('sha256', $ip);           // store a hash, not the raw IP
    return isset($times[$key]) ? time() - $times[$key] : PHP_INT_MAX;
}

/** Remembers that this IP just sent a message, and forgets entries older than a day. */
function recordMessageTime(string $dir, string $ip): void
{
    if (!preparePrivateDir($dir)) {
        return;
    }
    $file = "$dir/rate-limit.php";
    $times = is_file($file) ? readRateFile($file) : [];
    $times = array_filter($times, fn($t) => $t > time() - 86400);
    $times[hash('sha256', $ip)] = time();
    file_put_contents($file, "<?php http_response_code(404); exit; ?>\n" . json_encode($times), LOCK_EX);
}

function readRateFile(string $file): array
{
    $lines = file($file, FILE_IGNORE_NEW_LINES);
    $data = json_decode($lines[1] ?? '', true);
    return is_array($data) ? $data : [];
}

/**
 * Sends or saves the message depending on config 'mail_mode'.
 * Returns true if it worked.
 */
function deliverMessage(array $config, string $dir, array $msg): bool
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

    // 'file' mode: one JSON line per message in messages/messages.log.php
    if (!preparePrivateDir($dir)) {
        return false;
    }
    return appendPrivateLine("$dir/messages.log.php", json_encode($msg, JSON_UNESCAPED_UNICODE));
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

  <?php if (!$formAvailable): ?>
    <div class="alert alert-info" role="status">
      The contact form is switched off on this demo site.
      Please email us at <a href="mailto:hello@example.com">hello@example.com</a> instead.
    </div>
  <?php else: ?>

  <?php if ($flash): ?>
    <div class="alert alert-success" role="status"><?= e($flash) ?></div>
  <?php endif; ?>

  <?php if ($sendFailed): ?>
    <div class="alert alert-error" role="alert">Sorry, your message could not be sent. Please try again later or email us directly.</div>
  <?php elseif (isset($errors['form'])): ?>
    <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
  <?php elseif ($errors): ?>
    <!-- id="field-errors-alert": main.js hides this once every field is fixed (review fix #6) -->
    <div class="alert alert-error" role="alert" id="field-errors-alert">Please fix the highlighted fields below.</div>
  <?php endif; ?>

  <!-- novalidate: we show our own error messages (PHP here, JavaScript in main.js) -->
  <form class="form" id="contact-form" method="post" action="/contact.php" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

    <!-- SECURITY 2: honeypot. Hidden from people and screen readers; bots fill it in. -->
    <div class="hp-field" aria-hidden="true">
      <label for="kt_hp_field">Leave this empty</label>
      <input type="text" id="kt_hp_field" name="kt_hp_field" tabindex="-1" autocomplete="off">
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
  <?php endif; ?>
</section>

<section aria-labelledby="other-ways">
  <h2 id="other-ways">Other ways to reach us</h2>
  <!-- PLACEHOLDER: real email and social links -->
  <p>Email: <a href="mailto:hello@example.com">hello@example.com</a></p>
  <p>Facebook: <a href="https://facebook.com/" rel="noopener">facebook.com/kutitap</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
