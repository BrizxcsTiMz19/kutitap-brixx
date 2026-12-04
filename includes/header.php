<?php
require_once __DIR__ . '/init.php';

// Shared header. Each page sets these before including this file:
//   $pageTitle       - text for the <title> tag (must be different on every page)
//   $pageDescription - (optional) text for the meta description, about 150 characters
//   $pageNoIndex     - (optional) true = ask search engines not to list this page (e.g. 404)
$pageTitle       = $pageTitle ?? 'Home';
$pageDescription = $pageDescription ?? 'Kutitap Collective trains, manages and supports Filipino live streamers and content creators. Sa Kutitap, ikaw ang bida!';
$pageNoIndex     = $pageNoIndex ?? false;

// The menu comes from SITE_PAGES in includes/init.php (also used by sitemap.xml)
$navItems = SITE_PAGES;

// Which page are we on? Used to highlight the current menu link and for the canonical address.
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$canonicalUrl = isset(SITE_PAGES[$currentPage]) ? pageUrl($currentPage) : null;

$fullTitle = $pageTitle . ' | ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($fullTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
  <?php if ($pageNoIndex): ?>
    <meta name="robots" content="noindex">
  <?php endif; ?>
  <?php if ($canonicalUrl): ?>
    <!-- Canonical: tells Google the one true address (so / and /index.php count as one page) -->
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">
  <?php endif; ?>

  <!-- Open Graph: the preview card when the link is shared on Facebook, Messenger, Viber etc. -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= SITE_NAME ?>">
  <meta property="og:title" content="<?= htmlspecialchars($fullTitle) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
  <?php if ($canonicalUrl): ?>
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
  <?php endif; ?>
  <meta property="og:image" content="<?= htmlspecialchars(siteUrl()) ?>/images/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Kutitap Collective: Sa Kutitap, ikaw ang bida!">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Favicons: SVG for modern browsers, .ico for older ones, PNG for phone home screens -->
  <link rel="icon" href="/images/favicon.svg" type="image/svg+xml">
  <link rel="icon" href="/favicon.ico" sizes="32x32">
  <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
  <meta name="theme-color" content="#762D43">

  <!-- Fonts: Fraunces 600 (headings), Plus Jakarta Sans 400/700 (body): the Kutitap Collective brand fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- media="print" + onload: the font file loads in the background without blocking the page.
       Text shows straight away in the fallback font, then switches when the font arrives.
       (Lighthouse fix: "render-blocking resources") -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;700&display=swap"
        media="print" onload="this.media='all'">
  <noscript>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;700&display=swap">
  </noscript>

  <!-- asset() adds ?v=<last changed time>, so browsers fetch the new file after every change
       even though .htaccess tells them to cache it -->
  <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">

  <!-- Adds class "js" to <html> straight away, so CSS knows JavaScript is on.
       Without JS the menu simply stays open: nobody gets locked out of the nav. -->
  <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>

<header class="site-header">
  <div class="container header-inner">
    <a class="logo" href="/">
      <span class="logo-star" aria-hidden="true">✦</span> Kutitap Collective
    </a>

    <!-- Mobile menu button: hidden unless JavaScript is on (see main.js and style.css) -->
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
      <span aria-hidden="true">☰</span> Menu
    </button>

    <nav class="main-nav" id="main-nav" aria-label="Main">
      <ul>
        <?php foreach ($navItems as $file => $label): ?>
          <li>
            <a href="/<?= $file === 'index.php' ? '' : $file ?>"
               <?= $file === $currentPage ? 'aria-current="page"' : '' ?>>
              <?= htmlspecialchars($label) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</header>

<main id="main" class="container">
