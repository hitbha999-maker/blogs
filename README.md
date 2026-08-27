# Lumen — a premium single-author blog

A fast, elegant blog for **one owner**, built with plain **PHP, HTML, CSS and JavaScript**.
No database, no build tools, no dependencies. Upload the folder to your `public_html`
and it just works.

![theme](https://img.shields.io/badge/theme-light%20%2B%20dark-6d28d9) ![php](https://img.shields.io/badge/PHP-7.4%2B-777bb3) ![deps](https://img.shields.io/badge/dependencies-none-16a34a)

---

## ✨ Features

- **Beautiful, modern UI** — editorial serif headings, refined spacing, soft shadows.
- **Light + dark theme** toggle (remembers the visitor's choice, no flash on load).
- **Owner dashboard** — create, edit, publish/unpublish and delete posts.
- **Rich editor** — formatting toolbar, live preview, cover + in-article image uploads.
- **Flat-file storage** — every post is saved in `data/posts.json`. No MySQL needed.
- **Fast & responsive** — works great on phones, tablets and desktop.
- **Secure by default** — hashed password, CSRF protection, protected data folder.

---

## 🚀 Install (2 minutes)

1. **Upload** everything in this folder into your `public_html` (or a subfolder).
2. Make sure these folders are **writable** by PHP (chmod `755` or `775`):
   - `data/`
   - `assets/uploads/`
3. Visit your site — you'll see the sample posts.
4. Go to **`/admin/login.php`** and sign in.

### Default login
```
username: admin
password: admin123
```

> ⚠️ **Change the password immediately** (see below).

---

## 🔧 Configure

Open **`includes/config.php`** and edit:

| Setting | What it does |
|---|---|
| `SITE_NAME` | Your blog's name (shown in the header, footer, favicon). |
| `SITE_TAGLINE` | The big line on the homepage hero. |
| `OWNER_NAME` | Shown as the author and in the footer. |
| `SITE_EMAIL` | Contact email in the footer. |
| `ADMIN_USERNAME` | Your login username. |
| `ADMIN_PASSWORD_HASH` | Your login password (hashed — see below). |
| `date_default_timezone_set` | Your timezone, e.g. `Asia/Kolkata`. |

### Change your password
Run this in any terminal (or an online PHP sandbox) and paste the result into
`ADMIN_PASSWORD_HASH`:

```bash
php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT);"
```

---

## 📝 Writing posts

1. Sign in → **Dashboard** → **＋ New post**.
2. Add a title, write your content (use the toolbar or type HTML).
3. Optionally add a **cover image** and **tags** (comma separated).
4. Toggle **Visible on site** and hit **Publish**.

Drafts (visibility off) stay hidden from the public but you can still preview them
while logged in.

---

## 📁 Structure

```
├── index.php            Homepage (hero + post grid)
├── post.php             Single article page
├── admin/
│   ├── login.php        Owner login
│   ├── index.php        Dashboard
│   ├── edit.php         Create / edit a post
│   ├── upload.php       Image upload endpoint
│   └── logout.php
├── includes/            config, functions, header, footer
├── assets/
│   ├── css/style.css    All styles + theming
│   ├── js/main.js       Theme toggle, reading bar, share
│   ├── js/editor.js     Editor toolbar + uploads
│   └── uploads/         Your uploaded images
├── data/posts.json      Your posts (auto-managed)
└── .htaccess            Caching, gzip, security headers
```

## Requirements
PHP 7.4 or newer. No extensions beyond the standard build. No database.

## Backups
To back up your entire blog, just download `data/posts.json` and the
`assets/uploads/` folder.
