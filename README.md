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
- includes/kutitap-data.php   services, the six programmes and Lakas ng Lima (edit content here)
- includes/izar-family.php   the Izar Connect family

## Hosting on Vercel

Vercel runs this site through the community PHP runtime (`vercel-php`):

- `vercel.json` sends CSS, JS and images straight to the browser and every other address to `api/index.php`.
- `api/index.php` runs only the pages on its list; everything else gets the 404 page.
- The contact form emails messages through Formspree when the Vercel environment variable `FORMSPREE_FORM_ID` is set. Without it, the page shows an email link instead (Vercel can't keep saved messages).

To deploy: sign in at vercel.com with GitHub → **Add New → Project** → import `kutitap-brixx` → **Deploy**.
Every `git push` to `main` updates the live site automatically.
