<?php
// TEMPLATE ONLY: safe to commit because it has no real details.
//
// To use: copy this file to config.php and fill in real values.
// config.php is in .gitignore, so it never goes to GitHub.
// Best place for config.php: one folder ABOVE the web root (outside htdocs),
// so nobody can open it in a browser. includes/load-config.php looks there first.

return [
    // The site's full address, no slash at the end. Used in sitemap.xml, robots.txt,
    // canonical links and share previews.
    // '' = work it out automatically (fine locally). On the live site put your real address,
    // e.g. 'https://kutitap-brixx.example.com'
    'site_url' => '',

    // How contact messages are delivered:
    //   'file' = save to a file (good for local testing and free hosts that block mail())
    //   'mail' = send with PHP mail()
    'formspree_form_id' => '',   // optional: Formspree form ID (letters and numbers) to email messages
    'mail_mode' => 'file',

    // Who receives contact messages
    'mail_to'   => 'you@example.com',

    // "From" address. Use an address on your own domain, or many hosts reject the mail.
    'mail_from' => 'no-reply@example.com',

    // Folder for saved messages when mail_mode is 'file'.
    // null = the messages/ folder in the project (locked by .htaccess, and files are saved as .php that show nothing).
    // Better on a live host: a folder outside htdocs, e.g. dirname(__DIR__) . '/messages'
    'messages_dir' => null,

    // SMTP details: used later if we switch to PHPMailer (Plan B, Hour 5).
    // Never put real passwords in this example file.
    'smtp_host' => 'smtp.example.com',
    'smtp_user' => 'you@example.com',
    'smtp_pass' => 'CHANGE_ME',
    'smtp_port' => 587,
];
