<?php
// Custom "page not found" page. .htaccess sends missing pages here
// (ErrorDocument 404 /404.php). It must still send the 404 status code,
// so search engines know the page doesn't exist.
http_response_code(404);

$pageTitle = 'Page not found';
$pageDescription = 'Sorry, we could not find that page.';
$pageNoIndex = true;    // don't list this page in search results
require __DIR__ . '/includes/header.php';
?>
<div class="page-header">
  <h1>Oops! Page not found</h1>
  <p>This page seems to have twinkled away. The page may have moved, or the address might have a typo.</p>
</div>

<section aria-labelledby="try-these">
  <h2 id="try-these">Try one of these instead</h2>
  <div class="btn-group">
    <a class="btn btn-primary" href="/">Go to the home page</a>
    <a class="btn btn-outline" href="/kutitap-world.php">Explore Kutitap World</a>
    <a class="btn btn-outline" href="/contact.php">Contact us</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
