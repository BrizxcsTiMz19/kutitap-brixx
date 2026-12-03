<?php
// Shared header. Set $pageTitle before including this file.
$pageTitle = $pageTitle ?? 'kutitap';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?> | kutitap-brixx</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <a class="logo" href="/">kutitap</a>
    <nav aria-label="Main">
      <a href="/">Home</a>
    </nav>
  </div>
</header>
<main class="container">
