# Deploy checklist: kutitap-brixx → free host (Plan B)

> ✅ **Live on Vercel (4 Dec 2026): https://kutitap-brixx.vercel.app**
> InfinityFree was down, so the site moved to Vercel (free Hobby plan, connected to GitHub).
> Every `git push` to `main` updates the live site automatically. HTTPS is built in.
> The contact form is switched off on Vercel (it can't keep saved messages); the page shows an email link.
> The InfinityFree / TinkerHost steps below are kept for a PHP host with FTP later.

Follow from top to bottom. Tick each box as you go: `[ ]` → `[x]`.
This file is in `docs/`, which is **never uploaded**.

> 🔐 **Passwords:** keep your FTP password in your notebook or password manager.
> Never paste it into Claude, a commit or any file except `.vscode/sftp.json` (gitignored).

---

## A. When the activation email arrives (≈10 min)

- [ ] Log in to the InfinityFree control panel
- [x] Write down your **site address**: `kutitap-brixx.infinityfreeapp.com`
- [ ] Write down your **FTP details** (control panel → *FTP Details*):
  - Host: `________________` (often `ftpupload.net`, check your panel)
  - Username: `________________` (looks like `if0_12345678`)
  - Password: in your notebook only
  - Port: `21`
- [ ] Check **PHP version is 8.x** (control panel → *PHP version* or *Account details*)
- [ ] **SSL:** control panel → *SSL Certificates* → request a free certificate for your address.
  It can take a while; carry on while it's pending.
- [ ] Test the host: open the online **File Manager** → `htdocs` → create `index.php` with
  `<?php echo "It works";` → visit your address → you see **It works**
- [ ] In `htdocs`, **delete** the test `index.php` and any sample files the host put there
  (e.g. `index2.html`). Our files replace them.
- [ ] Send your address to the trainer

---

## B. Connect VS Code to the host (≈10 min)

- [x] VS Code → Extensions → install **SFTP** (by *Natizyskunk*; works with plain FTP too)
- [x] Press `Ctrl+Shift+P` → **SFTP: Config** → it creates `.vscode/sftp.json`
- [x] Check `.vscode/` is in `.gitignore` (it is ✅) so the file never reaches GitHub
- [x] Replace the file's contents with this, filling in **your** host and username:

```json
{
  "name": "kutitap-brixx (InfinityFree)",
  "protocol": "ftp",
  "host": "YOUR-FTP-HOST",
  "port": 21,
  "username": "YOUR-FTP-USERNAME",
  "remotePath": "/htdocs",
  "uploadOnSave": false,
  "ignore": [
    ".vscode",
    ".git",
    ".gitignore",
    "docs",
    "messages",
    "router.php",
    "README.md",
    "config.php",
    "config.example.php"
  ]
}
```

- [ ] Password: leave it **out** of the file at first. If the extension asks for it, type it in.
  If it won't connect without it, add `"password": "..."` (the file is gitignored, but never share it).
- [ ] If uploads hang: add `"passive": true` (see *Common problems* below)

---

## C. Upload (≈10 min)

**Upload these** into `/htdocs`:

| Upload | What it is |
|--------|------------|
| `index.php` `about.php` `workshops.php` `news.php` `contact.php` | The 5 pages |
| `404.php` `sitemap.php` `robots.php` | Not-found page and SEO files |
| `.htaccess` | Server rules (404 page, hidden folders, sitemap address) |
| `favicon.ico` | Browser tab icon |
| `assets/` | CSS and JavaScript |
| `images/` | Favicons and share image |
| `includes/` | Shared header, footer, settings, news loader |
| `data/` | `news.json` and its `.htaccess` |

**Do NOT upload:**

| Skip | Why |
|------|-----|
| `.git/` `.gitignore` `.vscode/` | Your local tools; `.vscode` may contain your password |
| `docs/` | Planning notes (brief, style, this checklist) |
| `messages/` | Your **local test** messages |
| `router.php` | Only for the local `php -S` server |
| `README.md` `config.example.php` | Not needed on the server |

- [ ] Right-click the project in the Explorer → **SFTP: Upload Folder** (the `ignore` list skips the "do not upload" items)
- [ ] Check in the File Manager that `htdocs` has `index.php` at the top level (not inside another folder)

---

## D. Create `config.php` on the server by hand (≈5 min)

Not through Git, not through the project folder. Create it with the host's **File Manager**.

**Where:** try one folder **above** `htdocs` first (safest: browsers can't reach it).
If the host doesn't let you create files there, put it **inside** `htdocs`: `.htaccess`
blocks `config*.php` anyway. `includes/load-config.php` checks both places.

Contents (copy, then change the parts in CAPITALS):

```php
<?php
return [
    'site_url'  => 'http://YOUR-ADDRESS',   // change to https:// in step F
    'mail_mode' => 'file',                  // free hosts usually block mail()
    'mail_to'   => 'YOUR-EMAIL',
    'mail_from' => 'no-reply@YOUR-ADDRESS',

    // Where contact messages are saved:
    //   config.php ABOVE htdocs  → __DIR__ . '/messages'  (outside the website: best)
    //   config.php INSIDE htdocs → null                   (htdocs/messages, locked)
    'messages_dir' => __DIR__ . '/messages',

    'smtp_host' => '', 'smtp_user' => '', 'smtp_pass' => '', 'smtp_port' => 587,
];
```

- [ ] `config.php` created, with your real address in `site_url`
- [ ] Open `http://YOUR-ADDRESS/config.php` in the browser → must show the **404 page**

---

## E. Live test on http (≈10 min)

- [ ] Home page loads with colours, fonts and the gold star tab icon
- [ ] Click **every** menu link and button: no 404s, no PHP warnings
- [ ] `/sitemap.xml` shows 5 addresses starting with **your** address (not localhost)
- [ ] `/robots.txt` shows the `Sitemap:` line with your address
- [ ] `/anything-wrong` shows the "Oops! Page not found" page
- [ ] These all show the 404 page: `/data/news.json` `/docs/` `/includes/header.php` `/messages/` `/.htaccess`
- [ ] **Contact form:** empty → 4 errors · bad email → error · real message → "Thank you"
- [ ] The message was saved: File Manager → `messages/messages.log.php` (above `htdocs` if config is there)
- [ ] **Rate limit check:** send a 2nd message from a **different device** (e.g. your phone on mobile data)
  within a minute. It should go through. If it says "Please wait a minute", the host shares one
  address for everyone: tell Claude, we'll adjust the rate limit.
- [ ] Open the site on your **phone**: ☰ menu opens and closes, cards stack, back-to-top works

---

## F. Switch on HTTPS (≈5 min, only when SSL is issued)

- [ ] Control panel shows the SSL certificate as **issued / active**
- [ ] `https://YOUR-ADDRESS` opens **without** a browser warning
- [ ] In the local `.htaccess`, remove the `#` from these 3 lines, then upload `.htaccess` again:
  ```
  RewriteCond %{HTTPS} off
  RewriteCond %{HTTP:X-Forwarded-Proto} !https
  RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
  ```
- [ ] In the server's `config.php`, change `site_url` to `https://YOUR-ADDRESS`
- [ ] `http://YOUR-ADDRESS` now jumps to `https://` automatically
- [ ] `/sitemap.xml` addresses now start with `https://`
- [ ] Commit the `.htaccess` change locally: `git commit -am "Turn on HTTPS redirect"`

> ⚠️ If the site stops opening after this step: put the `#` back on the 3 lines, upload
> `.htaccess` again, and wait for SSL to finish.

---

## G. Final checks and share (≈10 min)

- [ ] Lighthouse on the **live** site (Chrome → F12 → Lighthouse → Mobile): accessibility **90+**
- [ ] Share preview: paste your link into a Messenger chat (don't send) → the star image card appears
- [ ] Tag the release: `git tag v1.0` (and `git push --tags` once GitHub is connected)
- [ ] Post your link in the group chat 🎉

---

## Launch checklist (from the training plan)

- [ ] Every page loads with no PHP warnings (`display_errors` is switched off automatically on the live site by `includes/init.php`)
- [ ] Contact form delivers (saved to file for practice); spam protection on (honeypot, CSRF, rate limit)
- [ ] HTTPS on; http redirects to https (no www rule needed on a free subdomain)
- [ ] Mobile layout checked on a real phone
- [ ] Lighthouse accessibility 90 or higher
- [ ] Titles, meta descriptions, favicon, sitemap.xml, robots.txt in place
- [ ] No passwords or config files in the GitHub repository
- [ ] New release tagged in Git (`v1.0`)
- [ ] Owner has approved all text and images (still placeholders: for the real kutitap.org later)

---

## Common problems

| Problem | What to do |
|---------|------------|
| "Not active" or default host page | Check email; wait. Still not active at Hour 5 → sign up at googiehost.com |
| 404 or blank page after upload | `index.php` must be directly inside `htdocs`, not in a sub-folder |
| Upload hangs or fails | Check host, username, port 21; add `"passive": true` to `sftp.json` |
| Changes don't show | Hard refresh: `Ctrl+F5` |
| Browser says "not secure" | SSL not issued yet: use http for now, skip step F until it is |
| Site won't open after step F | Undo step F (put the `#` back), wait for SSL |
| Contact form says "could not be sent" | The `messages` folder couldn't be created: set `messages_dir` to `null` in `config.php` |
| Stuck for more than 5 minutes | Paste the exact error or a screenshot into Claude, then ask the trainer |
