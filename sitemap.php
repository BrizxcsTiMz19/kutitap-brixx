<?php
// Builds sitemap.xml: the list of pages for Google and other search engines.
// Visitors use the address /sitemap.xml; .htaccess quietly runs this file instead.
// Pages come from SITE_PAGES in includes/init.php, so a new menu page is added automatically.
require __DIR__ . '/includes/init.php';

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ([...array_keys(SITE_PAGES), 'privacy.php'] as $file): ?>
  <url>
    <loc><?= htmlspecialchars(pageUrl($file), ENT_XML1) ?></loc>
    <lastmod><?= date('Y-m-d', filemtime(__DIR__ . '/' . $file)) ?></lastmod>
  </url>
<?php endforeach; ?>
</urlset>
