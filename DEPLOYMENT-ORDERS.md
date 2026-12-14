# NewGen Shop – Orders, Payments, Products & Admin Panel: Deployment Guide

## Banner & content corrections (2026-12-14, second package)

Front-end only, like the package below, and it **includes** that package: the `index.html` here contains both sets of changes. If the first 2026-12-14 package is not live yet, deploy only this one.

| Correction | What changed (all in `index.html` unless noted) |
| --- | --- |
| Home banner, slide 3 | Client's updated banner 3 (Google Drive *Banner 3 (1).jpg* and *Banner Mobile.jpg*). **New** `assets/banner-3-2026-12.webp` (desktop, 1500×700, 130 KB) and `assets/banner-3-2026-12-mobile.webp` (≤640px screens, 1500×1500, 191 KB). Same sizes and ratio as before, so the slider crops it the same way. Slides 1 and 2 are unchanged, as the client confirmed. The old `banner-3.webp` / `banner-3-mobile.webp` **stay**: the About Us header still uses them. |
| Our Competitive Edge bullets | The four orange bullets sat 3–9px below the first line of their text (the `•` character was drawn at 1.5× the text size). They are now drawn as dots centred on the first line at every screen width. Wording unchanged. This also removes the 6px sideways scroll the Home page had at 1024px. |
| Our Specialization (About Us) | Card heading *Tablets & Bolus Manufacturing* → **Bolus Manufacturing**, and its image alt text. Image: client's *White Bolus Tablets Product Shot.png* (1536×1024) → **new** `assets/bolus-manufacturing-2026-12.webp` (800×600, 7 KB). It was trimmed to the cards' 4:3 shape by removing white background only, so all three boluses are fully visible. The old `Tablets.webp` is no longer referenced but is left on the server. |

**Deploy (exact files):**

1. Back up the live `index.html` (for rollback).
2. Upload to the document root, replacing the existing file: `index.html`.
3. Upload to `assets/` (new files): `banner-3-2026-12.webp`, `banner-3-2026-12-mobile.webp`, `bolus-manufacturing-2026-12.webp`, `our-journey-2026.webp`, `our-journey-2026-mobile.webp`.
4. If they are still on the server, delete from `assets/`: `our-journey-new.webp`, `our-journey-new-mobile.webp`, `our-journey-new-original.webp`, `our-journey-new-mobile-original.webp`. Do **not** delete `banner-3.webp` or `banner-3-mobile.webp`.
5. Do **not** touch `index.php`, `.htaccess`, `api/`, `admin/`, `uploads/`, the server config or the database. If the host or a CDN caches pages, purge it.
6. Check on the live site at desktop and phone width: let the Home slider reach slide 3 (or tap its dot) and confirm the new banner; slides 1 and 2 look as before. Check the four *Our Competitive Edge* bullets line up with the first line of their text, and that About Us → Our Specialization shows *Bolus Manufacturing* with the white-bolus photo. Then do the checks for the first package below.

**Rollback:** restore the backed-up `index.html`. The new images can stay; nothing else references them.

**Tested locally only** (Docker: PHP 8.4, MariaDB, Apache; Chrome at 360/390/768/1024/1440/1920px on Home, About, Contact, Shop, a Shop product page, a product-catalogue page, Cart, Checkout and My Orders): 234/234 checks for this package passed. They covered the slider (each slide shows its own desktop or mobile file, the arrows, dots and autoplay work), the bullet position (within 1px of the first-line centre at every width), the Specialization cards, the About header, no sideways scroll, no broken images and no console errors. The first package's 446 checks were re-run: 446/446 passed, including the 1024px scroll check that failed before. A Cash on Delivery order and the admin login page were checked too. Nothing has been verified on the live server.

## Website corrections (2026-12-14)

Front-end only: no PHP, API, database, configuration or `.htaccess` change. The live site already runs the 2026-11-24 package, so this is a small replacement.

| Correction | What changed (all in `index.html` unless noted) |
| --- | --- |
| WhatsApp chat | The floating **Live Chat** button and its browser alert are removed. They are replaced by a round WhatsApp-green (`#25D366`) button, bottom-right on every public page, linking to `https://wa.me/919944792794` (the client-approved Get Quote number) in a new tab. Phones open the WhatsApp app; computers open WhatsApp Web/Desktop. No pre-filled text, chatbot or API. On phones the copyright line at the very bottom has side padding so the button never covers it. |
| About Us spacing | The gap between *From Vision to Vitality* and *Our Values* is now 80px on desktop/tablet and 48px on phones (was 200px / 160px / 90–110px). Only the two paddings that meet there changed; headings, text and images are untouched. |
| Our Journey image | Client's new timeline (2010, 2015, 2020, 2025, 2026) from Google Drive `our-journey-new.jpg`, 3840×1838. **New** `assets/our-journey-2026.webp` (desktop, 3840×1838, 312 KB) and `assets/our-journey-2026-mobile.webp` (≤640px screens, the same image scaled to 1672×800, 147 KB, not cropped). The alt text lists the new years. The new file names mean browsers cannot show the old cached image (images are cached for a month). |
| Footer social icons | Facebook `https://www.facebook.com/profile.php?id=61579722761195`, Instagram `https://www.instagram.com/newgen_bioscience10`, LinkedIn `https://www.linkedin.com/company/newgen-bioscience-pvt-ltd/`. All three open in a new tab with `rel="noopener noreferrer"`; icon design unchanged. |
| Sales number | Footer `Sales: +91 93848 14974` → `tel:+919384814974` (was 6382094004, which appeared nowhere else). Contact page: a new **Sales** line with the same number and link, below the existing *Phone +91 9994444012*, which is unchanged. Office number, e-mails, address and the Get Quote WhatsApp number are unchanged. |

**Deploy (exact files):**

1. Back up the live `index.html` and `assets/our-journey-new*.webp` (for rollback).
2. Upload to the document root, replacing the existing file: `index.html`.
3. Upload to `assets/`: `our-journey-2026.webp`, `our-journey-2026-mobile.webp` (new files).
4. Delete from the server's `assets/` (no longer referenced): `our-journey-new.webp`, `our-journey-new-mobile.webp`, `our-journey-new-original.webp`, `our-journey-new-mobile-original.webp`.
5. Do **not** touch `index.php`, `.htaccess`, `api/`, `admin/`, `uploads/`, the server config or the database. If the host or a CDN caches pages, purge it.
6. Check on the live site at desktop and phone width: the green WhatsApp button (bottom-right) opens WhatsApp to +91 99447 92794, and no "Live Chat" alert appears. Check the About gap, the new 2010–2026 timeline, the footer icons (the three profiles) and `Sales: +91 93848 14974` in the footer and on Contact. Tapping it on a phone starts a call. Then place a Cash on Delivery test order and cancel it in the admin panel.

**Rollback:** restore the backed-up `index.html` and the four `our-journey-new*.webp` files. The two new images can stay; nothing references them.

**Tested locally only** (Docker: PHP 8.4, MariaDB, Apache; Chrome at 360/390/768/1024/1440/1920px on Home, About, Contact, Shop, a Shop product page, a product-catalogue page, Cart, Checkout and My Orders): 445/446 checks passed. One check failed: the Home page scrolls 6px sideways at 1024px. This is caused by the existing *Competitive Edge* image block, is already on the live site, and was left unchanged (outside this request). WhatsApp, social and Get Quote links were checked by clicking; COD checkout, My Orders and the admin login page work; no console errors. Nothing has been verified on the live server yet.

## Logo update (2026-11-24)

Updated the About page image with the supplied About-Us-Banner.webp and regenerated favicon.ico, assets/favicon-16.png, assets/favicon-32.png and assets/apple-touch-icon.png from the supplied JPG logo. Upload these assets plus index.html and admin/index.html together. Versioned image links refresh browser caches.

This package is deployed by the hosting/deployment team; the developer has no access to the production server. The Hostinger deployment has **not yet passed the production smoke test** below – do not treat the system as production-ready until it has. Items marked **[DEPLOY TEAM]** need confirmation from the people who run the server.

## 2026-11-24 update: admin login fix and Razorpay go-live

**Files changed:** `admin/index.html` (the username box no longer auto-capitalises or auto-corrects on phones), `tools/create-admin.php` (hidden password entry typed twice, `--hash-only` mode, can reset any existing username, clears the login lockout), **new** `tools/razorpay-check.php` (checks the Razorpay keys without creating an order or payment). The payment and login code under `api/` is unchanged. **No database migration.**

**Tested locally only** (Docker: PHP 8.4, MariaDB 10.11, Apache, a stand-in Razorpay API, real HMAC signatures): 45/45 API checks (admin login cases, password reset, sessions, orders/products/categories, status change, image upload, COD payment recording, logout, valid/forged/repeated payment callbacks, webhook signature and replay, failure → retry, amount mismatch, no secrets in responses), 10/10 browser checkout checks (success, cancel and failure each followed by Pay Now, COD, no console errors, 1440px and 390px), and 8/8 admin panel browser checks. **Nothing has been tested on the production server or against the real Razorpay service. Live Mode is not active.**

### Admin login: "Incorrect username or password."

Checked on the live site on 2026-11-24 without signing in: `/admin/` and `/api/admin-auth.php` respond, and the database connection works (`/api/products.php` returns the 9 products). The sign-in code is correct. It returns this message (HTTP 401) **only** when no **active** row in `admin_users` has that username **and** a bcrypt hash matching the typed password. The cause is therefore in the account data. Most likely the November login change (`admin-login-2026-11.sql`) was never imported. It renamed `ng-admin-afbmp` to `New gen@2026` and set a new password. If it was not imported, the new details are typed against the old account (or the old details against the new one). A lockout gives a **different** message (`Too many requests…`, HTTP 429). The 2026-11 SQL was tested on MySQL before it was handed over, and the hash was valid then.

**1. Diagnose (read-only; phpMyAdmin → site database → SQL):**

```sql
SELECT id, username, is_active, LENGTH(password_hash) AS hash_len, LEFT(password_hash, 4) AS hash_prefix,
       FROM_UNIXTIME(last_login_at) AS last_login
  FROM admin_users;
SELECT COUNT(*) AS recent_login_attempts FROM rate_hits WHERE action = 'login' AND created_at > UNIX_TIMESTAMP() - 900;
```

| Result | Meaning |
| --- | --- |
| No rows | No admin account → create one (step 2). |
| Username is `ng-admin-afbmp`, not `New gen@2026` | The November SQL was not imported → reset (step 2) **or** import it, then use the November credentials. |
| `is_active` = 0 for the user | Account disabled → step 2 re-activates it. |
| `hash_len` ≠ 60 or `hash_prefix` ≠ `$2y$` | Hash damaged on import (e.g. `$` eaten by a shell) → step 2. |
| Row looks correct | The password being typed is not the one hashed → step 2. |
| `recent_login_attempts` ≥ 10 | Lockout; `DELETE FROM rate_hits WHERE action = 'login';` |

Also confirm the site is using the database you are looking at: the database named in `db_name` in the server config (`newgen-config.php` above the web root, or `api/config.php`).

**2. Reset the password (the administrator picks it privately. Never put it in chat, WhatsApp, e-mail, code or the ZIP):**

- **With SSH (Hostinger hPanel → Advanced → SSH Access):** upload `tools/` for the moment. Then, from the site folder, run `php tools/create-admin.php '<username>'`. Type the password twice (12+ characters). Characters are hidden where the terminal allows. This works for an existing name, even one with spaces such as `New gen@2026`. It creates the account if it does not exist, re-activates it and clears the lockout. Only a bcrypt hash is stored. **Recommended:** a username without spaces or symbols, e.g. `newgen-admin`, because spaces and `@` are easy to mistype on phones.
- **Without SSH:** the administrator runs `php tools/create-admin.php --hash-only > hash.txt` on their own computer (PHP 8 required). It prints only the hash. Then, in phpMyAdmin:

  ```sql
  UPDATE admin_users SET password_hash = '<contents of hash.txt>', is_active = 1 WHERE username = '<username>';
  -- or, if SELECT returned no rows:
  INSERT INTO admin_users (username, password_hash, is_active, created_at) VALUES ('<username>', '<hash>', 1, UNIX_TIMESTAMP());
  DELETE FROM rate_hits WHERE action = 'login';
  ```

  Delete `hash.txt` afterwards. Paste the hash **only** into phpMyAdmin's SQL box. A shell command in double quotes destroys the `$` characters.
- Other admin data (orders, products, categories, payments, audit log) is not touched. Remove `tools/` from the server when you are done (it is also blocked from the web by `tools/.htaccess`).

**3. Verify:** follow the smoke test below: sign in, use a wrong password (it is rejected), open Orders, Products and Categories, change an order status, upload a product image, sign out.

### Razorpay: going live

The integration is already part of the site and is reused as it is: `create-order.php` → `payment-lib.php` → Razorpay Checkout → `verify-payment.php` / `razorpay-webhook.php`, plus `razorpay-order.php` for Pay Now. On the live site the checkout currently offers **Cash on Delivery only** (`"razorpay": false`), because no Razorpay keys are in the server config yet.

**Server config fields** (in `newgen-config.php`; type them in directly on the server. They never go in the ZIP, the code, chat or e-mail):

| Field | Value |
| --- | --- |
| `razorpay_key_id` | `rzp_test_…` for testing, then `rzp_live_…` (public: it is sent to the customer's browser) |
| `razorpay_key_secret` | The Key Secret that belongs to **that** Key ID (server only) |
| `razorpay_webhook_secret` | A **separate** random secret you type into the Razorpay webhook settings (not the Key Secret) |

**Steps:**

1. **Test mode first.** Put the Test Mode key pair and a test webhook secret in the config. Run `php tools/razorpay-check.php`. It confirms the Key ID and Key Secret are a valid pair from the same account and mode (it makes a read-only API call), that a separate webhook secret is set, and that curl is available. It never prints a secret.
2. **Test webhook:** Razorpay Dashboard (Test Mode) → Settings → Webhooks → URL `https://newgenbioscience.com/api/razorpay-webhook.php`, the webhook secret, and the events `payment.captured`, `order.paid` and `payment.failed`.
3. **Razorpay capture setting:** Account & Settings → Payment capture → **Automatic** (in both modes). The site marks an order Paid when Razorpay's signed checkout response arrives. With manual capture, an authorised payment that nobody captures is refunded automatically by Razorpay.
4. **Test-mode checks** with Razorpay test cards/UPI: a successful payment → *Paid*; a failed card → *Failed*, then Pay Now → *Paid*; closing the payment window → *Pending* with Pay Now; Razorpay Dashboard → Webhooks shows 200 responses; Admin → order detail shows the `pay_…` reference; My Orders shows the status; Cash on Delivery stays *Pending*. Then cancel the test orders in the admin panel, because their Razorpay order IDs exist only in Test Mode.
5. **Before Live Mode:** the Razorpay account is activated for live payments (KYC done); `https://newgenbioscience.com` is the registered website; HTTPS works; **written approval from the owner**.
6. **Switch to live:** replace the three values with the Live Key ID, Live Key Secret and a **new** live webhook secret. Add the same webhook in **Live Mode** (webhooks are set up separately for each mode). Run `php tools/razorpay-check.php` again; it must say `Mode: LIVE`.
7. **One controlled live payment** (small amount, approved by the owner). Check that it shows as captured in Razorpay, `payment_status = 'paid'` in the database, and *Paid* with the `pay_…` reference in the admin panel. Refund it in Razorpay if wanted, then use **Record refund** in the admin panel after cancelling the order.

To turn online payment off at any time, set `razorpay_key_id` back to `CHANGE_ME`. The checkout then offers Cash on Delivery only, and existing orders are not affected.

### Rollback

Code: re-upload the previous `admin/index.html` and delete `tools/` (the `api/` code did not change). Razorpay: set `razorpay_key_id` to `CHANGE_ME`. There is no database change to undo. Account changes: restore the `admin_users` table from the backup taken before the change.

## What this release adds (2026-11 update)

- **Innocell™ (Aquaculture):** product renamed from *Inocel* per the client. New packaging image `assets/Innocell.webp` (the old `assets/Inocel.webp` is no longer used). The product page is now `/products/aquaculture/innocell`; the old `/products/aquaculture/inocel` link still opens it and switches to the new URL.
- **Google tags:** Google Tag Manager (`GTM-P8KDLRBZ`) and the Google Search Console `google-site-verification` meta tag are in the `<head>` of `index.html`. The site is a single page, so this one head covers every route; no change to `admin/`.
- **SporoGEN-WS shop page:** the "Complete Gut Health Solution" heading above the description was removed from the code and the seed/migration SQL. On an **existing** database it is cleared by `api/migration-2026-11.sql`.
- **Enquiry form e-mail:** the Contact page form now sends every field (name, email, phone, country, profession, species, message, page, time) to the `notify_email` address via the new `api/enquiry.php`. The customer sees *Thank you* only when the mail was accepted by the server's mail system; otherwise an error is shown and the form keeps their text. Limited to 5 enquiries per hour per visitor.
- **New-order e-mail:** every new order (Cash on Delivery or online) e-mails the order ID, items, quantities, prices, total, payment method and the customer's contact and delivery details to `notify_email`. Sent exactly once per order (a repeated submit of the same checkout sends nothing). If mail fails, the order is still saved and the failure is written to the PHP error log.
- **SEO titles and meta descriptions (42 pages):** every page in the client's sheet `newgen-meta-tags.xlsx` now has its own `<title>` and `<meta name="description">`, exactly as supplied. They are stored once, in the `<script id="seo-meta">` block near the top of `index.html`. The new `index.php` writes the right pair into the HTML for each URL, so Google sees it without running JavaScript. While a visitor browses, the page updates them itself. Pages not in the sheet (cart, checkout) use the Home pair. `.htaccess` now sends every page URL to `index.php` instead of `index.html`. **PHP must run for the site root**, which it already does for `api/`.
- **Get Quote → WhatsApp:** now opens `https://wa.me/919944792794` with the product name, category, details and product link pre-filled.
- **Favicon:** NewGen logo icon: `favicon.ico` (site root), `assets/favicon-16.png`, `assets/favicon-32.png`, `assets/apple-touch-icon.png`; linked from `index.html` and `admin/index.html`.
- **Product URL changes with permanent (301) redirects** in `.htaccess`. Old links, bookmarks and Google results keep working:

  | Old URL | New URL |
  | --- | --- |
  | `/shop/product/sporogen-poultry` | `/shop/product/sporogen` |
  | `/shop/product/milkma-shop` | `/shop/product/milkma` |
  | `/shop/product/breed-ezy-shop` | `/shop/product/breed-ezy` |
  | `/products/poultry/ultra-zyme` | `/products/poultry/ultrazyme` |
  | `/products/poultry/flora-zyme` | `/products/poultry/florazyme` |
  | `/products/aquaculture/sporogen-aqua` | `/products/aquaculture/sporogen` |
  | `/products/aquaculture/spark-2x-aqua` | `/products/aquaculture/spark-2x` |
  | `/products/aquaculture/opti-ph-aqua` | `/products/aquaculture/opti-ph` |
  | `/products/aquaculture/inocel` | `/products/aquaculture/innocell` |
  | `/products/aquaculture/vimicell-aqua` | `/products/aquaculture/vimicell` |

  The three Shop URLs are product slugs in the database, renamed by `api/migration-2026-11.sql`; existing orders keep their history. Customers' saved carts are converted automatically in the browser.

## What this release adds (2026-10)

- **Product page content from the database:** subtitle (SporoGEN-WS now shows `ENRICH THE INTESTINAL HEALTH`), description heading, description, and five detail sections (Benefits, Features, Mode of Action, Recommendation, Presentation) with ordered bullet points – all editable in the admin panel.
- **Category management** (add, rename, safe delete with product reassignment) and **product Delete** (soft delete; order history is never touched).
- **Checkout payment methods:** Online Payment (Razorpay) and Cash on Delivery, with server-side verification, duplicate-submit protection, and a **Pay Now** retry.
- **Order management:** Payment Method / Payment Status / Order Status shown separately, status transitions, cancel with confirmation, **Record Payment** and **Record Refund**, payment history, and an admin audit log.
- Existing products, prices, images, orders and customers are preserved (additive database migration).

## What the system consists of

| Part | Files |
| --- | --- |
| Customer site | `index.html` (Shop, checkout, order confirmation, **My Orders** tracking by Order ID) |
| Public API | `api/products.php` (catalogue, categories, payment options), `api/create-order.php` (also e-mails new orders), `api/enquiry.php` (Contact form e-mail), `api/track-order.php`, `api/razorpay-order.php` (Pay Now), `api/verify-payment.php`, `api/razorpay-webhook.php` |
| Staff API (login required) | `api/admin-auth.php`, `api/admin-products.php`, `api/admin-categories.php`, `api/admin-orders.php` |
| Admin panel | `admin/index.html` → `https://<site>/admin/` |
| Shared code | `api/bootstrap.php` (DB, sessions, CSRF, rate limiting, audit log), `api/payment-lib.php` (Razorpay helpers), `api/mail-lib.php` (notification e-mail); `*-lib.php` are blocked from the web by `.htaccess` |
| Database | `api/schema.mysql.sql` (fresh install), `api/migration-2026-10.sql` + `api/migration-2026-11.sql` (**existing** databases), `api/seed-products.sql` + `api/seed-product-content.sql` (fresh install data) |
| Uploads | `uploads/products/` (+ its `.htaccess`) – product images uploaded by staff |
| CLI helpers | `tools/create-admin.php` (create/reset a staff login, or `--hash-only`), `tools/razorpay-check.php` (check Razorpay keys, read-only) |

**Single source of truth:** products, prices, categories and product content live in the database. The Shop pages read them through `api/products.php`, and `create-order.php` prices every order from the same tables; prices sent by the browser are ignored. The old `api/catalog.php` and the token-based `api/admin-status.php` were removed; all order-status and payment changes go through the signed-in admin panel (or Razorpay's signed webhook) only.

## Requirements **[DEPLOY TEAM]**

- Apache or LiteSpeed (Hostinger) honouring `.htaccess` (`AllowOverride All`, `mod_rewrite`). The `.htaccess` files are required – they protect `api/` internals and make `uploads/` non-executable.
- PHP 8.1+ with `pdo_mysql`, `mbstring`, `fileinfo` and **`curl`** (used to create Razorpay orders); `gd` strongly recommended (images are re-encoded and shrunk to 1200px; without it they are validated and stored as-is).
- MySQL/MariaDB database + user (SELECT/INSERT/UPDATE/DELETE/CREATE, and **ALTER** for the one-time migration).
- HTTPS on the production domain (session cookie is marked `Secure` automatically over HTTPS; Razorpay Checkout requires HTTPS).
- `uploads/products/` writable by the PHP user.
- A way to run SQL (phpMyAdmin/cPanel) and, ideally, SSH/CLI to run `tools/create-admin.php` (alternative below).
- If the host sets `upload_max_filesize` / `post_max_size` below 5 MB, raise them (the app rejects images over 5 MB).
- **Outgoing e-mail from PHP** (`mail()`; enabled by default on Hostinger). Notification mails are sent from `mail_from`, which must be an address **on the site's own domain** (SPF/DKIM), otherwise receiving servers may reject or spam them. Add to the server config (see `api/config.sample.php`):

  ```php
  'notify_email' => 'marketing@newgenbioscience.com',   // recipient for enquiries and new orders
  'mail_from'    => 'no-reply@newgenbioscience.com',  // sender; must exist on / be allowed for the site's domain
  ```

  Without `notify_email` the enquiry form shows an error (it never pretends to have sent) and orders are saved without a notification mail.

## Upgrade an existing production site

The production database already has the earlier tables, so use the **migration**, not the schema file.

1. **Back up** the site files and export the database (phpMyAdmin → Export).
2. In phpMyAdmin select the site database → **Import** → `api/migration-2026-10.sql`.
   - It only adds columns, indexes and tables, and checks each one first, so it is safe to import again if something is interrupted.
   - Existing orders, customers, products, prices, pack sizes and images are not changed. Old orders show payment method **Not recorded**.
   - It seeds the four default categories and moves the existing product text (subtitle, description, detail sections) from the website into the database **once**, so it becomes editable in the admin panel. It also renames *SporoGEN Poultry* to **SporoGEN-WS** with the packaging subtitle. A marker row in `schema_migrations` stops it from ever overwriting admin edits on a re-run.
   - Verify: `SHOW TABLES;` now includes `categories`, `payments`, `product_sections`, `product_section_items`, `admin_audit_log`, `schema_migrations`; and `SELECT COUNT(*) FROM categories;` returns 4.
   - **Already upgraded in October?** Skip `migration-2026-10.sql`; go straight to 2b.
   - **2b.** Then **Import** → `api/migration-2026-11.sql` (always). It renames the three Shop slugs (`sporogen-poultry` → `sporogen`, `milkma-shop` → `milkma`, `breed-ezy-shop` → `breed-ezy`) and clears the old SporoGEN-WS heading. Prices, pack sizes, content and images are unchanged; old orders keep their history. Safe to import twice.
     - Verify: `SELECT slug, name FROM products ORDER BY sort_order;` lists `sporogen`, `milkma`, `breed-ezy` (and no `-poultry` / `-shop` slugs).
   - **2c.** Add `notify_email` and `mail_from` to the server config (see *Requirements* above).
3. Upload `index.html`, **`index.php` (new)**, `.htaccess` (redirects), `favicon.ico`, `admin/`, the whole `api/` folder and the whole `assets/` folder (new: `Innocell.webp`, `favicon-16.png`, `favicon-32.png`, `apple-touch-icon.png`; delete `assets/Inocel.webp` from the server). **Do not overwrite** your server config (`newgen-config.php` or `api/config.php`) or anything in `uploads/products/`.
4. Check the live site and admin panel with the smoke test below. Cash on Delivery works immediately; online payment stays disabled until the Razorpay keys are added (next section).
5. Delete the `tools/` folder from the server once you no longer need it (upload it again to reset a login or check the Razorpay keys), and any `.sql` files containing password hashes.

Import the **migration first, then upload the code**: the new code expects the new tables and columns.

## Razorpay online payments (optional until ready)

Razorpay keys live **only** in the server config file – never in `index.html`, the database or the ZIP.

1. In the Razorpay dashboard create API keys (use **Test mode** keys first). Add to `newgen-config.php` (or `api/config.php`), see `api/config.sample.php`:

   ```php
   'razorpay_key_id'         => 'rzp_test_xxxxxxxx',
   'razorpay_key_secret'     => '...',
   'razorpay_webhook_secret' => '...',
   ```

2. In Razorpay → Settings → Webhooks add `https://<site>/api/razorpay-webhook.php`, the same secret, and the events `payment.captured`, `order.paid` and `payment.failed`. The webhook also records payments for customers who paid but closed the browser before returning to the site.
3. Place a test order with Razorpay **test** keys and confirm: it becomes **Paid** only after payment; a cancelled or failed payment leaves it Pending/Failed; Pay Now works. Only then switch to the live keys. **No real payment should be made without the owner's explicit approval.** The full go-live checklist, including `tools/razorpay-check.php`, is in *2026-11-24 update* at the top.
4. Until the keys are present, the checkout shows Online Payment as unavailable and offers Cash on Delivery only; the payment endpoints refuse requests.

## Fresh install (new database)

1. Create the database/user. In phpMyAdmin import, in this order: `api/schema.mysql.sql`, `api/seed-products.sql`, `api/seed-product-content.sql`.
2. Create the config from `api/config.sample.php` with the real DB credentials:
   - Preferred: save as `newgen-config.php` **one level above the web root**.
   - Otherwise `api/config.php` (the `.htaccess` blocks it; verify `https://<site>/api/config.php` returns 403).
3. Upload `index.html`, `index.php`, `.htaccess`, `assets/`, `api/`, `admin/`, `uploads/`, `tools/`.
   - **On every later deployment do NOT overwrite or delete `uploads/products/*.(jpg|png|webp)`** – those are the staff-uploaded images and the database points to them. Deploy code files only.
4. Create the first staff login (next section), then run the smoke test.

## Create the first staff login

**The admin panel cannot be used until a row exists in `admin_users` – the table is empty after the schema import.** Passwords are never stored in the code, the ZIP or the database; only a bcrypt hash is stored.

- **With SSH/CLI** (run from the site folder): `php tools/create-admin.php <username>` – it asks for a password (min 12 characters) and stores only the hash. Run again with the same username to reset a password.
- **Without CLI (typical on shared hosting):** generate a bcrypt hash on any computer (`php -r "echo password_hash('YOUR-LONG-PASSWORD', PASSWORD_DEFAULT);"`), then in phpMyAdmin select the database → **SQL** tab (or **Import** a `.sql` file containing the same statement):

  ```sql
  INSERT INTO admin_users (username, password_hash, is_active, created_at)
  VALUES ('alice', '<bcrypt hash>', 1, UNIX_TIMESTAMP());
  ```

  Usernames: 3–40 characters (letters, digits, `.` `_` `-`). Passwords: 12+ characters. Keep any `.sql` file with a hash **out of the website folder and the ZIP**, and delete it after importing.
- Verify: `SELECT username, is_active FROM admin_users;` returns the new user with `is_active = 1`, then sign in at `/admin/`.
- Reset a password without CLI: generate a new hash and `UPDATE admin_users SET password_hash = '<new hash>' WHERE username = 'alice';`
- To disable a user: `UPDATE admin_users SET is_active = 0 WHERE username = 'alice';` (takes effect immediately).
- There is no change-password screen in the admin panel yet. Rotate any credential that was shared in chat/email/tickets.
- Consider restricting `/admin/` by IP at the web-server level as an extra layer.

## Using the admin panel (`/admin/`)

### Orders tab

Counts (total, received, processing, shipped, delivered, cancelled, payment pending) come live from the database. Search by Order ID / name / mobile and filter by **Order Status**, **Payment Status** or payment method. **View Order** shows the customer, delivery address, items with the prices charged at purchase time, **Payment method**, **Payment Status** (with the payment reference when there is one), **Order Status**, the status history and the payment history.

- **Order Status** and **Payment Status** are separate. A Cash on Delivery order can be *Delivered* while payment is still *Pending*.
- **Change order status** offers only valid next steps. **Cancel order** asks for confirmation and is only possible before the order is shipped.
- **Record payment** (COD, cash, UPI, bank transfer, cheque, other): enter method, amount received, payment date, optional reference and notes. Do this **only after the money has actually been received**. The amount must equal the order total (partial payments are rejected), a payment cannot be recorded twice, and a reference number cannot be reused.
- **Record refund** appears for a cancelled order that was paid. It only records that you refunded the customer (do the refund in Razorpay or your bank first); the panel never moves money.

### Products tab

Lists image, name, subtitle, category, price range, pack sizes and status. Actions: **Edit**, **View**, **Deactivate / Activate** and **Delete**.

- **Add / Edit product:** name, category, **subtitle** (shown directly under the name), **description heading**, **description**, image (JPG/PNG/WebP up to 5 MB), pack sizes with whole-rupee prices, availability, and the **detail sections** editor: add any of the five sections, set each heading, add/edit/remove/reorder bullet points, reorder or remove whole sections. Sections without bullet points are not shown to customers.
- **Deactivate** hides a product from the Shop temporarily. **Delete** removes it from the Shop and from the panel's list, but the row is kept (soft delete), and past orders keep their own copy of name, pack and price – so order history and reports are never affected.
- **Manage categories:** add a category, rename it (it updates everywhere), or delete it. A category that still has products must have them moved to another category first; the last remaining category cannot be deleted.

### Public product page layout

Name → subtitle → description heading → description. Benefits / Features / Mode of Action appear beside the product and Recommendation / Presentation below it, each group in the order set in the panel.

## Order status and payment rules

| Order status now | Can change to |
| --- | --- |
| Received | Processing, Shipped, Cancelled |
| Processing | Received, Shipped, Cancelled |
| Shipped | Processing, Delivered |
| Delivered | final |
| Cancelled | final |

- **Online (Razorpay) orders** start as Payment *Pending* and become *Paid* only when the server verifies Razorpay's signature (checkout callback) or receives Razorpay's signed webhook, and the amount matches the order total. A failed attempt marks the payment *Failed*; the customer can retry with **Pay Now** (confirmation page or My Orders). Reaching the success page never marks anything paid.
- **Cash on Delivery orders** start as Payment *Pending* and stay so until staff record the payment.
- **Cancelling a paid order** does not refund it. The order shows *Cancelled* with payment *Paid* and a warning until a refund is recorded (*Refunded*).
- Every status change, payment and refund is logged with the staff username; changes to categories and products go to the **admin audit log** (`admin_audit_log` table; view it in phpMyAdmin – there is no screen for it yet).

## Troubleshooting admin login

| Symptom | Cause / fix |
| --- | --- |
| `Too many requests. Please try again later.` (HTTP 429) | Login throttle: 10 attempts per 15 minutes per IP. **Every** attempt counts, including successful ones and attempts made before the account existed. Wait 15 minutes, or clear it: `DELETE FROM rate_hits WHERE action = 'login';` |
| `Incorrect username or password.` (HTTP 401) | Wrong credentials, or no row in `admin_users`, or `is_active = 0`, or a damaged hash. Run the diagnostic SQL in *2026-11-24 update → Admin login* at the top of this guide. Passwords are case-sensitive – paste rather than type, no trailing space. Stop after a few tries to avoid the 429 lockout. |
| The throttle trips on the very first careful attempt | The server may pass every visitor to PHP with the same IP (proxy/CDN), so all visitors share one bucket. Check: `SELECT ip_hash, COUNT(*) FROM rate_hits GROUP BY ip_hash;` – one hash with many hits from several people confirms it. Report it to the developer: the code must then read the real client IP from the host's trusted header. |
| Login succeeds but the panel keeps signing out | Site must be on HTTPS (cookie is `Secure`/`SameSite=Strict`, path `/api/`); sessions also expire after 2 hours idle. |
| `/api/admin-auth.php` returns 403/404 | `.htaccess` not honoured or `api/` not uploaded correctly. |
| Products or Orders fail to load after the upgrade | The migration was not imported (the new code needs the new columns/tables). Import `api/migration-2026-10.sql`. |

## Security notes

- Staff-only endpoints require a server-side session (HttpOnly, SameSite=Strict cookie scoped to `/api/`), a CSRF token header and a same-origin check on every change; accounts are re-checked on every request; 2-hour idle timeout; login limited to 10 attempts / 15 min / IP (keyed on PHP's `REMOTE_ADDR`; see Troubleshooting if the host sits behind a shared proxy).
- Payment status can only be changed by (a) a signed-in staff member through the admin API with a CSRF token, or (b) the server after verifying Razorpay's HMAC signature. Browser-supplied data never marks an order paid.
- Razorpay secrets exist only in the server config file. No secrets or tokens exist in frontend JavaScript or in the database. Customers never log in.
- Customer name/phone/email/address are returned only by the staff API; the public tracking API returns just Order ID, date, items, total, payment method and the two statuses.
- All admin-entered text is HTML-escaped when shown on the site; angle brackets are rejected on input.
- Uploaded files get random names, are re-encoded, and `uploads/products/.htaccess` blocks script execution.
- Prices always come from the database; browser-submitted prices are ignored.

## Known limitations

- Tested locally with PHP 8.3 against **MySQL 8.0** (Docker): the migration (applied twice, compared with a fresh install), the full API and browser suites, and Razorpay flows against a **mock** Razorpay API with real HMAC signatures. SQLite was used for quick runs only. **Not yet tested on the Hostinger production database** (different MySQL/MariaDB version, host and PHP build) and **not tested against the real Razorpay service** – repeat the smoke test there with Razorpay test keys **[DEPLOY TEAM]**.
- Partial payments are not supported (the recorded amount must equal the order total). Refunds are recorded manually; the panel does not call Razorpay's refund API.
- A product subtitle/description applies to the Shop page only; the Products & Services pages keep their own text.
- On the public page the five sections are grouped (three beside the product, two below it); order can be changed within each group.
- A category's internal key ("slug") never changes when it is renamed. Products are never hard-deleted, so a deleted product's name/slug stays reserved.
- The "Short description" and "Description" requirements are one field here: **Description** (shown below the Description heading).
- Milkma and Breed Ezy keep their existing images (no new photos were supplied). SporoGEN-WS uses the supplied SporoGEN-WS 1 kg pack photo; its URL stays `/shop/product/sporogen-poultry` so old links, carts and orders keep working.
- The admin audit log has no screen yet (query the table in phpMyAdmin).

## Production smoke test

1. Open `/shop`: all products show their images and the category filters match the admin categories; open SporoGEN-WS – name, subtitle `ENRICH THE INTESTINAL HEALTH`, description heading, description and sections show.
2. Checkout with **Cash on Delivery** → Order ID shown, cart cleared, confirmation says payment is Pending.
3. `/admin/` → sign in → the order appears with method *Cash on Delivery*; set it to *Shipped* then *Delivered*; payment is still *Pending*; **Record payment** → *Paid*.
4. `/my-orders` → enter the Order ID → shows the statuses and payment method; no personal details are shown.
5. With Razorpay **test** keys: place an online order, pay with a test card → *Paid* only afterwards; close the window instead → *Pending* with a working **Pay Now**.
6. Admin → Products: edit subtitle/description/bullets and reload the product page; add a category and a product in it; delete a test product and confirm old orders still show it.
7. Cancel a test order (confirmation required) and check the history; sign out; confirm `/api/admin-orders.php` returns 401 when opened directly.
8. **E-mail:** send the Contact form → *Thank you* shown and the enquiry arrives at `notify_email` (check spam). The COD test order from step 2 also arrived there as **New order NG-…**, once.
9. **URLs:** open each old URL in the table at the top → the address bar shows the new URL and the right product (in a terminal: `curl -I https://<site>/products/poultry/ultra-zyme` returns `301` with `Location: …/ultrazyme`). Click **Get Quote** on any product → WhatsApp opens for +91 99447 92794 with the product pre-filled.
10. Browser tab shows the NewGen icon (hard-refresh; browsers cache favicons).
11. **SEO:** open `/about`, `/products/poultry/ultrazyme` and `/shop/product/milkma` and use **View page source** (Ctrl+U). Each has its own `<title>` and `<meta name="description">` from the client sheet, once each. In a terminal, `curl -s https://<site>/about | grep -E "<title>|name=.description"` shows the About pair. If every page shows the Home pair, PHP is not running `index.php`: check that `index.php` was uploaded and that `.htaccess` is the new one.
