<?php
require_once __DIR__ . '/init.php';

// Shared header. Each page sets these before including this file:
//   $pageTitle       - text for the <title> tag
//   $pageDescription - (optional) text for the meta description
$pageTitle       = $pageTitle ?? 'Home';
$pageDescription = $pageDescription ?? 'Kutitap runs free coding, digital art and computer skills workshops for young people.';

// The menu: file name => link text. Add a page here and it appears in the nav.
$navItems = [
    'index.php'     => 'Home',
    'about.php'     => 'About',
    'workshops.php' => 'Workshops',
    'news.php'      => 'News',
    'contact.php'   => 'Contact',
];

// Which page are we on? Used to highlight the current menu link.
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?> | kutitap</title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">

  <!-- Fonts: Poppins 600 (headings), Nunito Sans 400/700 (body). See docs/style.md -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;700&family=Poppins:wght@600&display=swap">

  <link rel="stylesheet" href="/assets/css/style.css">

  <!-- Adds class "js" to <html> straight away, so CSS knows JavaScript is on.
       Without JS the menu simply stays open: nobody gets locked out of the nav. -->
  <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>

<header class="site-header">
  <div class="container header-inner">
    <a class="logo" href="/">
      <span class="logo-star" aria-hidden="true">★</span> kutitap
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
