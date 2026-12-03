# NBN – Nate By Nature · Installation & Configuration Guide

This package is a complete, deployment-ready PHP website. The only things left to set up are
the **SMTP password** (and any hosting-specific settings below).

---

## 1. Requirements

| Requirement | Notes |
|---|---|
| PHP **7.4 or newer** (PHP 8.1+ recommended) | Any standard shared host (cPanel, Plesk, Hostinger, etc.) |
| PHP extensions: `openssl`, `mbstring`, `json`, `session` | Enabled by default on almost every host |
| Apache with `.htaccess` (recommended) | Nginx works too, see section 9 |
| Outbound SMTP allowed | Most hosts allow port 587 or 465 |

No database, Composer or Node.js is needed on the server. PHPMailer is already included in `vendor/`.

---

## 2. Upload the files

1. Unzip the package on your computer.
2. Upload **the contents of the `nbn-nate-by-nature` folder** to your web root (usually `public_html/`),
   keeping the folder structure exactly as it is. Make sure hidden `.htaccess` files are uploaded too.
3. Make these two folders writable by PHP (permission `755`, or `775` if your host requires it):
   - `storage/logs/`
   - `storage/ratelimit/`
4. Visit your domain. The site should load straight away.

> **Installing in a sub-folder** (e.g. `example.com/nbn/`)? Everything works with relative paths. Only
> one line needs changing: in `.htaccess` set `ErrorDocument 404 /nbn/404.php`.

---

## 3. Configure SMTP (required for the forms)

All SMTP settings live in **`config/mail.php`**, which is separate from the site code and blocked
from web access. A clean copy of the template is in `config/mail.example.php`.

Open `config/mail.php` and set:

```php
'host'       => 'smtp.gmail.com',
'port'       => 587,
'encryption' => 'tls',
'auth'       => true,
'username'   => 'n8bynature@gmail.com',
'password'   => 'YOUR_SMTP_OR_APP_PASSWORD',   // ← replace this
'from_email' => 'n8bynature@gmail.com',
'to_email'   => 'graphicslodge5@gmail.com',    // all submissions are delivered here
```

Until the placeholder password is replaced, the forms show a friendly
"please email n8bynature@gmail.com directly" message and log the reason in `storage/logs/mail.log`.

### Option A: Gmail (n8bynature@gmail.com)

Gmail requires an **App Password**; your normal Gmail password will not work.

1. Sign in to the Google account **n8bynature@gmail.com**.
2. Go to **Google Account → Security** and turn on **2-Step Verification** (required for App Passwords).
3. Go to **Google Account → Security → App passwords** (or visit https://myaccount.google.com/apppasswords).
4. Create an app password named e.g. "NBN Website". Google shows a 16-character password.
5. Paste it into `'password'` in `config/mail.php` (the spaces can be removed).
6. Keep `host` = `smtp.gmail.com`, `port` = `587`, `encryption` = `tls`.
   If your host blocks port 587, use `port` = `465` with `encryption` = `ssl`.

### Option B: Your hosting provider's email (e.g. cPanel)

1. Create a mailbox in your hosting control panel (e.g. `website@yourdomain.com`).
2. Use the SMTP details your host provides, typically:
   - `host` = `mail.yourdomain.com`, `port` = `465`, `encryption` = `ssl` (or `587` + `tls`)
   - `username` = the full mailbox address, `password` = the mailbox password
3. Set `from_email` to **the same mailbox address** (most providers reject other senders).

### Recipients and options

| Setting | Purpose |
|---|---|
| `to_email` | Where every submission is delivered (set to **graphicslodge5@gmail.com**) |
| `cc`, `bcc` | Extra recipients, e.g. `['n8bynature@gmail.com']` |
| `send_confirmation` | `true` = the visitor also receives a "we've received your message" copy |
| `subject_prefix` | Added to every notification subject (default `[NBN Website]`) |
| `rate_limit_max` / `rate_limit_minutes` | Anti-spam limit per visitor (default 5 per 15 minutes) |
| `min_fill_seconds` | Submissions faster than this are treated as bots (default 3) |
| `debug_log` | Writes SMTP diagnostics to `storage/logs/mail.log` (passwords are never logged) |

Each notification email uses the visitor's address as **Reply-To**, so pressing *Reply* answers them directly.

### Moving the config outside `public_html` (recommended)

For extra security you can keep the credentials outside the web root. The site checks these locations in order:

1. The path in the environment variable `NBN_MAIL_CONFIG`
2. `../nbn-config/mail.php` (a folder **next to** the site folder, e.g. `/home/user/nbn-config/mail.php` when the site is in `/home/user/public_html/`)
3. `config/mail.php`

To use option 2: create the folder `nbn-config` beside `public_html`, move `config/mail.php` into it,
and delete the copy inside `public_html/config/`.

---

## 4. Test the forms

1. Open **Contact → General message**, fill it in and submit. You should see a "Message sent" confirmation.
2. Check the inbox of **graphicslodge5@gmail.com** (and its spam folder the first time).
3. Also test **Request a Track** and **Booking enquiry**.
4. If something fails, open `storage/logs/mail.log` (via FTP or File Manager) for the exact SMTP error.

### Troubleshooting

| Log message | Fix |
|---|---|
| `SMTP password is still the placeholder value` | Edit `config/mail.php` and set the real password |
| `SMTP Error: Could not authenticate` | Wrong username/password. For Gmail use an **App Password** (section 3A) |
| `Could not connect to SMTP host` | Port blocked by the host: try `465` + `ssl`, or ask the host to allow outbound SMTP |
| `Sender address rejected` | `from_email` must be the SMTP mailbox itself (or a verified alias) |
| "Your session has expired" on submit | Refresh the page. Sessions must be enabled (default on all hosts) |
| Emails land in spam | Use the hosting mailbox with SPF/DKIM set up for your domain, or mark as "Not spam" in Gmail |

---

## 5. Spam & security protection (built in)

- **CSRF token** on every form (blocks forged submissions)
- **Honeypot field** (bots that fill it are silently discarded)
- **Minimum fill time** using a signed timestamp (instant bot submissions are rejected)
- **Rate limiting** per visitor IP and session
- **Link-spam filter** (more than 3 links in a message is rejected)
- **Strict server-side validation**; only known track IDs, genres and event types are accepted
- Header-injection safe (all single-line fields are stripped of line breaks; PHPMailer handles encoding)
- `config/`, `includes/`, `partials/`, `storage/` and `vendor/` are **blocked from web access** by `.htaccess`
- Forms work **with or without JavaScript** (AJAX with instant feedback, or a standard POST with on-page messages)

---

## 6. Editing content

| What | Where |
|---|---|
| Public email, phone, service area, social links, time zone | `config/site.php` |
| Genres, music library tracks, equipment, services, gallery, FAQs | `includes/data.php` |
| Page text | the page files (`about.php`, `services.php`, ...) |
| Shared header / footer | `includes/header.php`, `includes/footer.php` |
| Reusable blocks (forms, CTA, gallery, etc.) | `partials/` |
| Styles | `assets/css/style.css` (custom) + `assets/css/tailwind.css` (compiled) |
| Interactions | `assets/js/main.js` |

**Music library:** the tracks in `includes/data.php` are sample content. Replace them with Nate's real
library, then set `'sample_library' => false` in `config/site.php` to remove the "Sample" labels.

**Phone / service area:** fill in `phone` and `service_area` in `config/site.php`; empty values show "To be confirmed".

**Social links:** replace each `'#'` in `config/site.php` with the profile URL; placeholder links show a "coming soon" note.

**Images:** stored in `assets/images/` (WebP). To swap one, replace the file keeping the same name, or update the path in `includes/data.php`.

---

## 7. Optional: rebuilding Tailwind CSS

Only needed if you add **new** Tailwind utility classes to the PHP templates (existing classes are already compiled):

```bash
npm i -D tailwindcss@3.4.17
npx tailwindcss -c tailwind.config.js -i input.css -o assets/css/tailwind.css --minify
```

`tailwind.config.js`:

```js
module.exports = {
  content: ['./*.php', './includes/*.php', './partials/*.php', './assets/js/main.js'],
  theme: { extend: {
    colors: { ink: { DEFAULT: '#050505', 2: '#101010' }, card: '#151515', line: '#242424',
              mute: '#A1A1A1', neon: { DEFAULT: '#39FF14', 2: '#70FF35' } },
    fontFamily: { display: ['"Space Grotesk"', 'sans-serif'], body: ['Manrope', 'sans-serif'] }
  } }
};
```

`input.css`: `@tailwind base; @tailwind components; @tailwind utilities;`

---

## 8. Updating PHPMailer (optional)

PHPMailer 6.12 is bundled in `vendor/`. To update with Composer: `composer update phpmailer/phpmailer`.

---

## 9. Nginx configuration (if not using Apache)

`.htaccess` files are ignored by Nginx. Add the following to the server block:

```nginx
index index.php;
error_page 404 /404.php;

location ~ ^/(config|includes|partials|storage|vendor)/ { deny all; return 404; }
location ~ /\.(?!well-known) { deny all; }
location ~ ^/(composer\.(json|lock)|.*\.md)$ { deny all; }

location / { try_files $uri $uri/ $uri.php?$query_string; }
location ~ \.php$ {
    include fastcgi_params;
    fastcgi_pass unix:/run/php/php8.2-fpm.sock;   # adjust to your PHP version
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
}
```

---

## 10. File structure

```text
nbn-nate-by-nature/
├── index.php  about.php  music.php  request.php  equipment.php
├── services.php  gallery.php  contact.php  privacy.php  404.php
├── .htaccess                 Security, 404, caching, optional clean URLs
├── config/
│   ├── site.php              Public settings (email, socials, time zone)
│   ├── mail.php              SMTP credentials (edit this, keep private)
│   └── mail.example.php      Clean SMTP template
├── handlers/submit.php       Form handler (validation, spam checks, PHPMailer)
├── includes/                 bootstrap, header, footer, data, mailer, icons
├── partials/                 Forms, hero, CTA, gallery, equipment, brand band…
├── assets/
│   ├── css/  style.css, tailwind.css
│   ├── js/   main.js, icons.js
│   ├── images/  photography, NBN logo + brand artwork (WebP/SVG)
│   ├── icons/   favicons
│   └── fonts/   Space Grotesk + Manrope (SIL OFL)
├── storage/logs/  storage/ratelimit/   (must be writable)
├── vendor/phpmailer/         PHPMailer 6.12 (LGPL 2.1)
├── composer.json / composer.lock
├── README.md  INSTALL.md
```

---

## 11. Credits & licences

- **Photography:** Pexels (Pexels License), colour-graded for the NBN palette
- **NBN logo and tree artwork:** supplied by the client
- **Fonts:** Space Grotesk & Manrope, SIL Open Font License 1.1
- **Icons:** Lucide (ISC), Simple Icons (CC0). Brand marks remain trademarks of their owners
- **PHPMailer:** LGPL 2.1
- Track previews are original tones synthesised in the browser; no audio files or streaming services are used.
