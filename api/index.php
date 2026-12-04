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
    '/workshops.php' => 'workshops.php',
    '/news.php'      => 'news.php',
    '/contact.php'   => 'contact.php',
    '/sitemap.xml'   => 'sitemap.php',
    '/robots.txt'    => 'robots.php',
];

// TEMPORARY check (remove after): only says yes/no, never shows values
if ($path === '/env-check-7f3a') {
    header('Content-Type: text/plain');
    $k = 'FORMSPREE_FORM_ID';
    echo 'getenv: ', getenv($k) !== false ? 'yes' : 'no', "\n";
    echo '_ENV: ', isset($_ENV[$k]) ? 'yes' : 'no', "\n";
    echo '_SERVER: ', isset($_SERVER[$k]) ? 'yes' : 'no', "\n";
    echo 'empty: ', trim((string) (getenv($k) ?: '')) === '' ? 'yes' : 'no', "\n";
    $names = array_keys(getenv());
    echo 'similar names: ', implode(', ', array_filter($names, fn($n) => stripos($n, 'FORM') !== false)), "\n";
    echo 'non-VERCEL/AWS custom vars: ', count(array_filter($names, fn($n) => !preg_match('/^(VERCEL|AWS|LAMBDA|_|PATH|LD_|LANG|TZ|HOME|PWD|SHLVL|NODE|PHP)/', $n))), "\n";
    exit;
}

$file = $routes[$path] ?? '404.php';

// header.php uses SCRIPT_NAME to highlight the current menu link and build
// the canonical address. Here it would say /api/index.php, so set the real page.
$_SERVER['SCRIPT_NAME'] = '/' . $file;

chdir($root);
require $root . '/' . $file;
