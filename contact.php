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
//
// On Vercel (no sessions or saved files) steps 1 and 6 use a cookie and
// ?sent=1 instead of the session, step 7 is left to Formspree, and messages
// are emailed through Formspree instead of saved to a file.
// ============================================================

require_once __DIR__ . '/includes/init.php';
$config = require __DIR__ . '/includes/load-config.php';

// Formspree (formspree.io) emails each message to you. Used when its form ID is set:
// on Vercel as the environment variable FORMSPREE_FORM_ID, or in config.php as 'formspree_form_id'.
$formspreeId = envValue('FORMSPREE_FORM_ID') ?: trim((string) ($config['formspree_form_id'] ?? ''));

// Vercel forgets saved files between visits, so there it can't use PHP sessions,
// save messages to a file or keep the rate-limit record. On Vercel the form
// therefore needs Formspree; without it the page shows an email link instead.
$canStoreFiles = !ON_VERCEL;
$formAvailable = $canStoreFiles || $formspreeId !== '';

if ($formAvailable && $canStoreFiles) {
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

// Allowed choices for "What’s it about?" (key => label).
// The server only accepts these keys, whatever the browser sends.
$topics = [
    'creator' => 'I’m a streamer or creator',
    'partner' => 'Brand or business partnership',
    'space'   => 'A Kutitap space (store, tournament, events)',
    'parent'  => 'I’m a parent or guardian',
    'intern'  => 'Internships',
    'updates' => 'Just keep me updated (no message needed)',
    'other'   => 'Something else',
];

// Allowed choices for "Where do you stream?" (optional). The server only accepts these keys.
$platforms = [
    'kumu'     => 'Kumu',
    'tiktok'   => 'TikTok Live',
    'facebook' => 'Facebook Live',
    'youtube'  => 'YouTube',
    'twitch'   => 'Twitch',
    'other'    => 'Somewhere else',
];

// Allowed choices for "What do you stream?" (optional).
$contentTypes = [
    'gaming'    => 'Gaming',
    'music'     => 'Music and performance',
    'talk'      => 'Talk, chat and variety',
    'lifestyle' => 'Lifestyle and IRL',
    'other'     => 'Something else',
];

// Limits
const MAX_NAME     = 100;
const MAX_URL      = 200;
const MAX_MESSAGE  = 3000;
const WAIT_SECONDS = 60;     // minimum time between messages from one address
const THANK_YOU    = 'Thank you! Your message has been sent. We will reply within a few days.';

// Where saved messages and the rate-limit record are kept.
// On the live site, set 'messages_dir' in config.php to a folder OUTSIDE htdocs (review fix #2).
$messagesDir = $config['messages_dir'] ?? __DIR__ . '/messages';

// SECURITY 1: create one CSRF token per visitor.
$csrfToken = '';
if ($formAvailable && $canStoreFiles) {
    // Normal hosts: keep the token in the visitor's session
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    $csrfToken = $_SESSION['csrf_token'];
} elseif ($formAvailable) {
    // Vercel (no sessions): keep the token in a protected cookie and in the form.
    // Another website can't read or set our cookie, so it can't send a matching
    // pair ("double-submit cookie").
    $csrfToken = textValue($_COOKIE, 'kt_csrf');
    if (!preg_match('/^[a-f0-9]{64}$/', $csrfToken)) {
        $csrfToken = bin2hex(random_bytes(32));
        setcookie('kt_csrf', $csrfToken, [
            'expires'  => 0,
            'path'     => '/',
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
    }
}

$errors = [];        // field name => error message
$old    = [          // values to put back in the form if there are errors
    'name'    => '',
    // Pre-fill from the "Stay in the loop" box on other pages (?email=...&topic=updates)
    'email'   => mb_substr(trim(textValue($_GET, 'email')), 0, 254),
    'topic'   => textValue($_GET, 'topic'),   // pre-select from links like contact.php?topic=creator
    'platform' => '',
    'content' => '',
    'channel' => '',
    'message' => '',
    'consent' => false,
];
$sendFailed = false;

if ($formAvailable && $_SERVER['REQUEST_METHOD'] === 'POST') {

    // textValue() always gives back a string, even if someone sends a list
    // like name[]=x. That used to crash trim() with a Fatal error (review fix #1).
    $old['name']    = trim(textValue($_POST, 'name'));
    $old['email']   = trim(textValue($_POST, 'email'));
    $old['topic']   = textValue($_POST, 'topic');
    $old['message'] = trim(textValue($_POST, 'message'));
    $old['platform'] = textValue($_POST, 'platform');
    $old['content'] = textValue($_POST, 'content');
    $old['channel'] = trim(textValue($_POST, 'channel'));
    $old['consent'] = textValue($_POST, 'consent') === 'yes';

    // SECURITY 1: check the token. hash_equals() compares safely (no timing leaks).
    if ($csrfToken === '' || !hash_equals($csrfToken, textValue($_POST, 'csrf_token'))) {
        $errors['form'] = 'Your session expired. Please try sending the form again.';
    }

    // SECURITY 2: honeypot. Real people never see this field.
    // Its name doesn't look like anything browsers autofill (review fix #8).
    // If it has a value, a bot filled it in: pretend it worked, but send nothing.
    if (textValue($_POST, 'kt_hp_field') !== '') {
        redirectWithThankYou($canStoreFiles);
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

    // Optional: where they stream. Empty is fine; anything else must be on the list.
    if ($old['platform'] !== '' && !array_key_exists($old['platform'], $platforms)) {
        $errors['platform'] = 'Please choose a platform from the list.';
    }

    // Optional: what they stream. Empty is fine; anything else must be on the list.
    if ($old['content'] !== '' && !array_key_exists($old['content'], $contentTypes)) {
        $errors['content'] = 'Please choose what you stream from the list.';
    }

    // Optional: channel link. Must be a normal web address (http or https).
    if ($old['channel'] !== '') {
        $scheme = strtolower((string) parse_url($old['channel'], PHP_URL_SCHEME));
        if (mb_strlen($old['channel']) > MAX_URL
            || !filter_var($old['channel'], FILTER_VALIDATE_URL)
            || !in_array($scheme, ['http', 'https'], true)) {
            $errors['channel'] = 'Please enter a full link, like https://kumu.live/yourname.';
        }
    }

    // Required: 18+ or a parent/guardian's OK
    if (!$old['consent']) {
        $errors['consent'] = 'Please confirm you are 18 or older, or have a parent or guardian’s permission.';
    }

    // A message is needed, except for "Just keep me updated"
    if ($old['message'] === '' && $old['topic'] !== 'updates') {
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
    // On Vercel there is nowhere to keep the record; Formspree limits sending there.
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (!$errors && $canStoreFiles && secondsSinceLastMessage($messagesDir, $ip) < WAIT_SECONDS) {
        $errors['form'] = 'You just sent a message. Please wait a minute before sending another.';
    }

    // No errors: deliver the message
    if (!$errors) {
        $sent = deliverMessage($config, $formspreeId, $messagesDir, [
            'time'    => date('c'),
            'name'    => $old['name'],
            'email'   => $old['email'],
            'topic'   => $topics[$old['topic']],
            'platform' => $platforms[$old['platform']] ?? 'Not given',
            'content' => $contentTypes[$old['content']] ?? 'Not given',
            'channel' => $old['channel'] !== '' ? $old['channel'] : 'Not given',
            'message' => $old['message'] !== '' ? $old['message'] : '(No message: wants updates)',
            'ip'      => $ip,
        ]);

        if ($sent) {
            if ($canStoreFiles) {
                recordMessageTime($messagesDir, $ip);
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // fresh token for next time
            }
            redirectWithThankYou($canStoreFiles);
        }
        $sendFailed = true;
    }
}

// Show the thank-you message once, then forget it
if ($canStoreFiles) {
    $flash = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
} else {
    $flash = textValue($_GET, 'sent') === '1' ? THANK_YOU : '';
}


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
 * SECURITY 6: Post/Redirect/Get. Redirect after sending, so refreshing the page
 * won't send the form again. The thank-you note is kept in the session, or on
 * Vercel (no sessions) passed as ?sent=1.
 */
function redirectWithThankYou(bool $useSession): never
{
    if ($useSession) {
        $_SESSION['flash'] = THANK_YOU;
        header('Location: /contact.php');
    } else {
        header('Location: /contact.php?sent=1');
    }
    exit;
}

/**
 * Sends the message to Formspree, which emails it to you.
 * Returns true if Formspree accepted it.
 */
function sendToFormspree(string $formId, array $msg): bool
{
    // A form ID is letters and numbers only: refuse anything else
    if (!preg_match('/^[A-Za-z0-9]+$/', $formId)) {
        return false;
    }
    $ch = curl_init('https://formspree.io/f/' . $formId);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode([
            'name'     => $msg['name'],
            'email'    => $msg['email'],   // Formspree uses it as the reply-to address
            'topic'    => $msg['topic'],
            'platform' => $msg['platform'],
            'streams'  => $msg['content'],
            'channel'  => $msg['channel'],
            'message'  => $msg['message'],
            '_subject' => 'Kutitap website: ' . $msg['topic'],
        ], JSON_UNESCAPED_UNICODE),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
    ]);
    curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    // (No curl_close: since PHP 8.0 the connection closes by itself.)
    if ($status < 200 || $status >= 300) {
        error_log("Formspree refused the message (HTTP $status)");
        return false;
    }
    return true;
}

/**
 * Sends or saves the message: Formspree if a form ID is set, otherwise
 * depending on config 'mail_mode'. Returns true if it worked.
 */
function deliverMessage(array $config, string $formspreeId, string $dir, array $msg): bool
{
    if ($formspreeId !== '') {
        return sendToFormspree($formspreeId, $msg);
    }

    if (($config['mail_mode'] ?? 'file') === 'mail') {
        $subject = 'Kutitap website: ' . $msg['topic'];
        $body    = "Name: {$msg['name']}\nEmail: {$msg['email']}\nTopic: {$msg['topic']}\n"
                 . "Streams on: {$msg['platform']}\nStreams: {$msg['content']}\nChannel: {$msg['channel']}\n\n{$msg['message']}\n";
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


$pageTitle = 'Contact Us';
$pageDescription = 'Get in touch with Kutitap Collective at hello@kutitap.org, or sign up for updates on workshops, events and applications.';
require __DIR__ . '/includes/header.php';

// Quick answers (question, answer HTML). Owner to approve before launch.
$faq = [
    ['Do I need a big following to join?',
     'No. Small channels are welcome. We look for the spark, not the subscriber count.'],
    ['I’m under 18. Can I still message you?',
     'Yes, as long as a parent or guardian is okay with it. The tick box on the form asks you to confirm that.'],
    ['Where is Kutitap based?',
     'Our crew works from Manila and London. We’re registered in the Philippines (SEC) and in England and Wales (company no. 15636941).'],
    ['How do the internships work?',
     'They run through the Izar Connect Institute, together with Izar Connect. <a href="/izar-connect.php">Read about the joint internship</a>.'],
    ['When is the next Lakas ng Lima or Weekend Palooza?',
     'Both are still to be announced. Pick “Keep me updated” on the form and we’ll let you know. <a href="/events.php">See past events</a>.'],
    ['What happens after I send the form?',
     'Your message goes to the Kutitap team only, and we reply to the email you gave. <a href="/privacy.php">How we handle your details</a>.'],
];
?>
<?php
// Short labels and icons for the topic chips (the full $topics labels go in the email)
$topicChips = [
    'creator' => ['🎥', 'I stream'],
    'partner' => ['💼', 'I’m a brand'],
    'parent'  => ['👪', 'Parent or guardian'],
    'intern'  => ['🎓', 'Internship'],
    'space'   => ['🎟️', 'Events & programmes'],
    'updates' => ['🔔', 'Keep me updated'],
    'other'   => ['👋', 'Just saying hi'],
];
?>
<!-- Kutitap Collective contact page: owner to approve before launch -->

<!-- JOIN HERO: a night-sky band. Left: the pitch and a stack of "live" cards. Right: the form in a card. -->
<section class="join-hero" aria-labelledby="join-heading">
  <div class="join-intro">
    <p class="chip chip-dark"><span aria-hidden="true">✦</span> Contact Us</p>
    <h1 id="join-heading">Your spark <span class="join-glow">starts here.</span></h1>
    <p class="join-lead">Streamers, brands, parents and the curious: tell us who you are and what you’re after.
       You don’t need a big following, just a reason to shine.</p>

    <ol class="join-next" aria-label="What happens next">
      <li><b>1</b> Pick who you are</li>
      <li><b>2</b> The crew reads it</li>
      <li><b>3</b> We email you back</li>
    </ol>

    <!-- Decoration: three stream "screens" in a loose pile -->
    <div class="live-stack" aria-hidden="true">
      <div class="live-card" style="--ch: #A799FF"><span class="live-dot">LIVE</span><span class="live-emoji">🎮</span><span class="live-title">Ranked night</span></div>
      <div class="live-card" style="--ch: #FFC93C"><span class="live-dot">LIVE</span><span class="live-emoji">🎤</span><span class="live-title">Open mic</span></div>
      <div class="live-card" style="--ch: #34D399"><span class="live-dot">LIVE</span><span class="live-emoji">💬</span><span class="live-title">Late-night talk</span></div>
    </div>
  </div>

  <div class="join-card" id="form-card">
  <?php if (!$formAvailable): ?>
    <!-- No way to send from the server here (no Formspree ID yet): the form opens the
         visitor's email app with the message filled in (main.js), so nothing is lost. -->
    <p class="alert alert-info" role="status">
      <span aria-hidden="true">✉️</span> When you press “Send it”, your email app opens with your message ready to go to
      <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>.
    </p>
  <?php endif; ?>

  <?php if ($flash): ?>
    <div class="alert alert-success" role="status"><?= e($flash) ?></div>
  <?php endif; ?>
  <?php if ($old['email'] !== '' && $_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
    <div class="alert alert-info" role="status">Almost there! Add your name, tick the box and press “Send it”.</div>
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
  <?php if ($formAvailable): ?>
  <form class="form" id="contact-form" method="post" action="/contact.php" novalidate>
  <?php else: ?>
  <!-- data-mailto: main.js turns the answers into an email. (A mailto: action would count as
       an insecure form, so the action stays on our own page and JavaScript does the work.) -->
  <noscript><p class="alert alert-info">JavaScript is off, so this form can’t open your email app.
    Please email <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a> directly.</p></noscript>
  <form class="form" id="contact-form" method="post" action="/contact.php" data-mailto="<?= SITE_EMAIL ?>" novalidate>
  <?php endif; ?>
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

    <!-- SECURITY 2: honeypot. Hidden from people and screen readers; bots fill it in. -->
    <div class="hp-field" aria-hidden="true">
      <label for="kt_hp_field">Leave this empty</label>
      <input type="text" id="kt_hp_field" name="kt_hp_field" tabindex="-1" autocomplete="off">
    </div>

    <!-- Topic as tappable chips (radio buttons underneath, so keyboards and screen readers work as usual) -->
    <fieldset class="form-field topic-chips" id="topic-group"
              <?= isset($errors['topic']) ? 'aria-invalid="true" aria-describedby="topic-error"' : '' ?>>
      <legend>Who are you?</legend>
      <div class="chip-options">
        <?php foreach ($topics as $key => $label): [$icon, $short] = $topicChips[$key]; ?>
          <label class="chip-option">
            <input type="radio" name="topic" value="<?= e($key) ?>" required <?= $old['topic'] === $key ? 'checked' : '' ?>>
            <span><span aria-hidden="true"><?= $icon ?></span> <?= e($short) ?></span>
          </label>
        <?php endforeach; ?>
      </div>
      <?php if (isset($errors['topic'])): ?>
        <p class="form-error" id="topic-error"><?= e($errors['topic']) ?></p>
      <?php endif; ?>
    </fieldset>

    <div class="form-row">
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
    </div>

    <!-- Streamer questions. main.js hides this group when another topic is picked. -->
    <div class="stream-fields" id="stream-fields">
      <p class="stream-fields-title"><span aria-hidden="true">🎥</span> About your stream <span class="optional">(optional)</span></p>
      <div class="form-row">
        <div class="form-field">
          <label for="platform">Where do you stream?</label>
          <select id="platform" name="platform"
                  <?= isset($errors['platform']) ? 'aria-invalid="true" aria-describedby="platform-error"' : '' ?>>
            <option value="">Choose one…</option>
            <?php foreach ($platforms as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $old['platform'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['platform'])): ?>
            <p class="form-error" id="platform-error"><?= e($errors['platform']) ?></p>
          <?php endif; ?>
        </div>

        <div class="form-field">
          <label for="content">What do you stream?</label>
          <select id="content" name="content"
                  <?= isset($errors['content']) ? 'aria-invalid="true" aria-describedby="content-error"' : '' ?>>
            <option value="">Choose one…</option>
            <?php foreach ($contentTypes as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $old['content'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['content'])): ?>
            <p class="form-error" id="content-error"><?= e($errors['content']) ?></p>
          <?php endif; ?>
        </div>
      </div>

      <div class="form-field">
        <label for="channel">Link to your channel</label>
        <input type="url" id="channel" name="channel" inputmode="url" maxlength="<?= MAX_URL ?>"
               placeholder="https://" value="<?= e($old['channel']) ?>"
               <?= isset($errors['channel']) ? 'aria-invalid="true" aria-describedby="channel-error"' : '' ?>>
        <?php if (isset($errors['channel'])): ?>
          <p class="form-error" id="channel-error"><?= e($errors['channel']) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="form-field">
      <label for="message">Message <span class="optional">(not needed for “Keep me updated”)</span></label>
      <textarea id="message" name="message" required maxlength="<?= MAX_MESSAGE ?>"
                placeholder="What would you like help with?"
                <?= isset($errors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : '' ?>><?= e($old['message']) ?></textarea>
      <?php if (isset($errors['message'])): ?>
        <p class="form-error" id="message-error"><?= e($errors['message']) ?></p>
      <?php endif; ?>
    </div>

    <div class="form-field form-check">
      <input type="checkbox" id="consent" name="consent" value="yes" required <?= $old['consent'] ? 'checked' : '' ?>
             <?= isset($errors['consent']) ? 'aria-invalid="true" aria-describedby="consent-error"' : '' ?>>
      <label for="consent">I’m 18 or older, or I have a parent or guardian’s permission to send this.</label>
      <?php if (isset($errors['consent'])): ?>
        <p class="form-error" id="consent-error"><?= e($errors['consent']) ?></p>
      <?php endif; ?>
    </div>

    <div class="form-send">
      <p class="note">Only the Kutitap team reads this. We use your details to reply, nothing else.
         <a href="/privacy.php">How we handle your details</a></p>
      <button type="submit" class="btn btn-primary">Send it <span aria-hidden="true">✦</span></button>
    </div>
  </form>
  </div>
</section>

<!-- OTHER WAYS: an envelope, an internship pass and two "registered" stamps -->
<section class="no-cv" aria-labelledby="get-in-touch">
  <p class="eyebrow">Other ways</p>
  <h2 id="get-in-touch">Prefer email or just checking us out?</h2>
  <div class="mailroom">
    <article class="envelope">
      <span class="envelope-flap" aria-hidden="true"></span>
      <span class="envelope-stamp" aria-hidden="true">✦</span>
      <p class="label">Email</p>
      <h3><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></h3>
      <p>For streamers, partners and anyone with a question about Kutitap.</p>
      <button type="button" class="copy-btn" data-copy="<?= SITE_EMAIL ?>" hidden>Copy address</button>
    </article>

    <article class="pass-card">
      <p class="pass-top"><span aria-hidden="true">🎓</span> Internships</p>
      <h3>Izar Connect Institute</h3>
      <p>Internships and training, run with Izar Connect.</p>
      <a href="/izar-connect.php">About the joint internship →</a>
      <span class="pass-holes" aria-hidden="true"></span>
    </article>

    <article class="stamps-card">
      <p class="label">Registered</p>
      <h3>Philippines &amp; United Kingdom</h3>
      <ul class="reg-stamps">
        <li class="reg-stamp" style="--ch: #4F46E5">
          <b aria-hidden="true">PH</b>
          <span>Securities and Exchange Commission (SEC)</span>
        </li>
        <li class="reg-stamp" style="--ch: #DB2777">
          <b aria-hidden="true">UK</b>
          <a href="<?= COMPANIES_HOUSE_URL ?>" target="_blank" rel="noopener">Companies House · Company no. 15636941<span class="visually-hidden"> (opens in a new tab)</span></a>
        </li>
      </ul>
    </article>
  </div>
</section>

<!-- WHO'S AWAKE: live clocks for the two cities (main.js keeps them ticking) -->
<section aria-labelledby="awake-heading">
  <p class="eyebrow">Two time zones</p>
  <h2 id="awake-heading">Who’s awake right now?</h2>
  <p>Our crew works from Manila and London, so your message lands with someone in one of these two time zones.</p>
  <div class="mini-clocks">
    <?php foreach ([['Manila', 'Philippines', 'Asia/Manila'], ['London', 'United Kingdom', 'Europe/London']] as [$city, $country, $zone]):
        $now = new DateTimeImmutable('now', new DateTimeZone($zone));
        $hour = (int) $now->format('G');
        $isDay = $hour >= 6 && $hour < 18; ?>
      <article class="city mini-clock <?= $isDay ? 'is-day' : 'is-night' ?>" data-zone="<?= $zone ?>">
        <span class="city-sky" aria-hidden="true"><?= $isDay ? '☀️' : '🌙' ?></span>
        <div>
          <h3><?= $city ?> <span class="mini-country">· <?= $country ?></span></h3>
          <p class="city-time"><time class="city-clock"><?= $now->format('g:i A') ?></time></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- FAQ as a stream chat: viewers ask, the crew answers -->
<section id="faq" aria-labelledby="faq-heading">
  <p class="eyebrow">Before you ask</p>
  <h2 id="faq-heading">Quick answers</h2>
  <div class="chat-window">
    <p class="chat-bar" aria-hidden="true"><span class="live-dot">LIVE</span> Stream chat <span class="chat-hint">tap a question</span></p>
    <div class="faq chat-faq">
      <?php foreach ($faq as $i => [$q, $a]): ?>
        <details class="faq-item">
          <summary><span class="chat-avatar" aria-hidden="true"><?= ['🙋', '🧒', '🌏', '🎓', '🎮', '📨'][$i % 6] ?></span><span class="chat-q"><?= e($q) ?></span></summary>
          <div class="chat-answer">
            <span class="chat-mod" aria-hidden="true">✦ Kutitap crew</span>
            <p><?= $a ?></p>
          </div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
