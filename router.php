<?php
// ============================================================
// router.php: FOR LOCAL TESTING ONLY. Don't upload it (the live server blocks it anyway).
//
// PHP's built-in server ignores .htaccess, so this copies its rules locally:
//   php -S localhost:8000 router.php
// ============================================================

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Friendly addresses for the SEO files
if ($path === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return true; }
if ($path === '/robots.txt')  { require __DIR__ . '/robots.php';  return true; }

// Private folders and files: pretend they don't exist
$private = '#^/(api|data|docs|includes|messages)(/|$)|/\.|^/(config.*\.php|router\.php|README\.md|vercel\.json)$#';
if (preg_match($private, $path)) {
    require __DIR__ . '/404.php';
    return true;
}

// A real file (page, CSS, image)? Let PHP's server handle it normally.
$file = __DIR__ . $path;
if ($path === '/' || is_file($file)) {
    return false;
}

// Anything else: our 404 page
require __DIR__ . '/404.php';
return true;
