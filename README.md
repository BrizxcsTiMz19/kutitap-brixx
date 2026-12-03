# kutitap-brixx

Practice redesign of kutitap.org, following the 5-hour training plan (3 Dec 2026).
Will be hosted on a free subdomain (Plan B), e.g. kutitap-brixx on InfinityFree.

## Run locally
    php -S localhost:8000 router.php

router.php makes the local server follow the same rules as .htaccess on the live host
(custom 404 page, sitemap.xml, robots.txt, private folders hidden). Local use only.
Then open http://localhost:8000

## Folders
- includes/    shared PHP parts (header, footer)
- assets/css/  stylesheet
- assets/js/   JavaScript
- images/      pictures and icons
- docs/        brief and style notes (not uploaded to the host)
- data/        news.json for dynamic content
