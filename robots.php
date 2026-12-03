<?php
// Builds robots.txt: rules for search engine robots.
// Visitors use the address /robots.txt; .htaccess quietly runs this file instead.
// It's PHP (not a plain .txt) so the Sitemap line always has the right full address.
require __DIR__ . '/includes/init.php';

header('Content-Type: text/plain; charset=UTF-8');
?>
# Robots may visit every public page
User-agent: *
Allow: /

# Private folders (also blocked by .htaccess)
Disallow: /data/
Disallow: /docs/
Disallow: /includes/
Disallow: /messages/

Sitemap: <?= siteUrl() ?>/sitemap.xml
