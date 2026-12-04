<?php
// ============================================================
// api/index.php: entry point FOR VERCEL ONLY.
//
// Vercel can't read .htaccess, so vercel.json sends every request
// (except CSS, JS and images) to this file, and this file picks the page.
// It only runs pages on the list below. Anything else (docs/, data/,
// includes/, config files...) gets the 404 page, like .htaccess does on Apache.
// ============================================================

$root = dirname(__DIR__);
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

// Address => page file
$routes = [
    '/'              => 'index.php',
    '/index.php'     => 'index.php',
    '/about.php'     => 'about.php',
    '/services.php'     => 'services.php',
    '/initiatives.php'  => 'initiatives.php',
    '/kutitap-world.php' => 'kutitap-world.php',
    '/events.php'       => 'events.php',
    '/izar-connect.php' => 'izar-connect.php',
    '/contact.php'      => 'contact.php',
    '/privacy.php'      => 'privacy.php',
    '/sitemap.xml'   => 'sitemap.php',
    '/robots.txt'    => 'robots.php',
];

$file = $routes[$path] ?? '404.php';

// header.php uses SCRIPT_NAME to highlight the current menu link and build
// the canonical address. Here it would say /api/index.php, so set the real page.
$_SERVER['SCRIPT_NAME'] = '/' . $file;

chdir($root);
require $root . '/' . $file;
