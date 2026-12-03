<?php
// Loads the site settings and returns them as an array.
// Looks in this order:
//   1. config.php one folder ABOVE the project (outside the web root: safest on a live host)
//   2. config.php in the project folder (gitignored, blocked by .htaccess in Hour 5)
//   3. config.example.php (placeholder values, so the site still runs locally)

$candidates = [
    dirname(__DIR__, 2) . '/config.php',
    dirname(__DIR__) . '/config.php',
    dirname(__DIR__) . '/config.example.php',
];

foreach ($candidates as $file) {
    if (is_file($file)) {
        return require $file;
    }
}

throw new RuntimeException('No config file found.');
