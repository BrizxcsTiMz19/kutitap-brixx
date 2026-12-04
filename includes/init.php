<?php
// Settings every page needs. Loaded first by header.php, contact.php, sitemap.php and robots.php.

// Dates and times in Philippine time
date_default_timezone_set('Asia/Manila');

// On the live site, never show PHP errors to visitors (they can reveal file paths).
// Errors still go to the server's error log. Locally we keep showing them, to help fix bugs.
/**
 * Reads a setting from the environment (e.g. Vercel → Settings → Environment Variables).
 * Different servers hand these to PHP in different places, so check all of them.
 */
function envValue(string $name): string
{
    $value = getenv($name);
    if ($value === false || $value === '') {
        $value = $_ENV[$name] ?? $_SERVER[$name] ?? '';
    }
    return trim((string) $value);
}

// ON_VERCEL: true when the site runs on Vercel (Vercel sets the VERCEL variable).
// Vercel runs PHP behind the scenes on "localhost", so check it first.
define('ON_VERCEL', getenv('VERCEL') !== false);
$isLocal = !ON_VERCEL
        && in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true);
ini_set('display_errors', $isLocal ? '1' : '0');
ini_set('log_errors', '1');

// The site's pages: file name => menu text.
// Used by the menu (header/footer) AND sitemap.xml, so they always match.
const SITE_PAGES = [
    'index.php'        => 'Home',
    'about.php'         => 'About Us',
    'kutitap-world.php' => 'Programmes',
    'events.php'        => 'Events',
    'izar-connect.php'  => 'IZAR Connect',
    'contact.php'      => 'Contact Us',
];

// Contact details used in the header, footer and pages
const SITE_NAME  = 'Kutitap Collective';
const SITE_EMAIL = 'hello@kutitap.org';
const IZAR_INTERNSHIP_URL = 'https://izarconnect.com/jointinternship/';
const COMPANIES_HOUSE_URL = 'https://find-and-update.company-information.service.gov.uk/company/15636941';

/**
 * The site's full address without a trailing slash, e.g. https://kutitap-brixx.example.com
 * Uses 'site_url' from config.php if set; otherwise works it out from the current request.
 * Set 'site_url' on the live site so links in sitemap.xml and share previews are always right.
 */
function siteUrl(): string
{
    static $url = null;
    if ($url !== null) {
        return $url;
    }

    $config = require __DIR__ . '/load-config.php';
    if (!empty($config['site_url'])) {
        return $url = rtrim($config['site_url'], '/');
    }

    $https = ON_VERCEL      // Vercel always uses HTTPS
          || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    // Only allow normal host-name characters, so a fake Host header can't inject anything
    $host = preg_replace('/[^A-Za-z0-9.\-:]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return $url = ($https ? 'https' : 'http') . '://' . $host;
}

/**
 * Link to a CSS/JS file with a version number, e.g. /assets/css/style.css?v=1764765432
 * The number is the file's last-changed time, so it changes whenever you edit the file.
 * Browsers can then cache files for a long time but still get updates straight away.
 */
function asset(string $path): string
{
    $file = dirname(__DIR__) . '/' . $path;
    $version = is_file($file) ? filemtime($file) : 0;
    // On Vercel, file times may not change between deploys, so use the Git commit instead
    $commit = getenv('VERCEL_GIT_COMMIT_SHA');
    if ($commit) {
        $version = substr($commit, 0, 8);
    }
    return '/' . $path . '?v=' . $version;
}

/** Address of a page: 'index.php' => https://site/ , 'about.php' => https://site/about.php */
function pageUrl(string $file): string
{
    return siteUrl() . '/' . ($file === 'index.php' ? '' : $file);
}
