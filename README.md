# Shree Gurukrupa Metal Cast Website (PHP)

PHP implementation of the **Shree Gurukrupa Metal Cast** corporate website (`https://shreegurukrupametal.com/`).

## Directory Structure

- `index.php` — Home page (hero slider, about section, counters, product range carousel, infrastructure overview)
- `about_us.php` — Company overview, mission/vision/values, why choose us, and infrastructure facility gallery with lightbox modal
- `products.php` — Unified product catalogue (all 12 categories with images and specifications), quality policy, ISO 9001:2015 certificate viewer, inspection/testing, and instruments
- `contacts.php` — Contact information, email links, Google Maps embed, and inquiry form with server-side PHP and client-side validation
- `catalogue_submit.php` — Footer catalogue email request handler (`POST`)
- `includes/` — Shared PHP partials and data:
  - `data.php` — Product menu items, home carousel items, hero slides, countries list
  - `products-data.php` — Technical specification tables and gallery images per product
  - `head.php`, `header.php`, `page-title.php`, `footer.php` — Shared layout partials
- `assets/` — CSS stylesheets (`header.css`, `custom.css`, Bootstrap/theme CSS), webfonts, images, and `js/main.js`
- `router.php` — Local PHP built-in web server router (supports `.php`, `/`, and `.html` routes)
- `.htaccess` — Apache rewrite rules (maps `.html` and extensionless URLs to `.php` and blocks direct access to `includes/`)

## Running Locally

Using PHP 8.1+ built-in server:

```powershell
php -S 127.0.0.1:8000 router.php
```

Then open `http://127.0.0.1:8000/` in your browser.

## Deployment (Apache / cPanel / Shared PHP Hosting)

1. Upload the contents of this directory (`*.php`, `includes/`, `assets/`, `.htaccess`) to your web root (e.g., `public_html/`).
2. Ensure `mod_rewrite` is enabled on Apache so `.htaccess` serves `index.php` and maps legacy `.html` URLs cleanly.
3. No build step or Node.js runtime is required.
