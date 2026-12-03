<?php
// Settings every page needs. Loaded first by header.php, contact.php, sitemap.php and robots.php.

// Dates and times in Philippine time
date_default_timezone_set('Asia/Manila');

// The site's pages: file name => menu text.
// Used by the menu (header/footer) AND sitemap.xml, so they always match.
const SITE_PAGES = [
    'index.php'     => 'Home',
    'about.php'     => 'About',
    'workshops.php' => 'Workshops',
    'news.php'      => 'News',
    'contact.php'   => 'Contact',
];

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

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    // Only allow normal host-name characters, so a fake Host header can't inject anything
    $host = preg_replace('/[^A-Za-z0-9.\-:]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return $url = ($https ? 'https' : 'http') . '://' . $host;
}

/** Address of a page: 'index.php' => https://site/ , 'about.php' => https://site/about.php */
function pageUrl(string $file): string
{
    return siteUrl() . '/' . ($file === 'index.php' ? '' : $file);
}
