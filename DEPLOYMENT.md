# ACMESGA 2027 — Institutional Deployment Guide

**Conference:** 3rd International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation (**ACMESGA 2027**)  
**Host:** Departments of ECE, EE & BME, JIS College of Engineering, Kalyani, Nadia, West Bengal, India  
**Intended Institutional Paths:** `/ACMESGA-2027/` (printed on official poster) or `/ACMESGA/`  
**Production Package:** `delivery/production/ACMESGA_2027_Website_Final_Production.zip`

---

## 1. Server Requirements

- **Web Server:** Apache 2.4+ (`mod_rewrite`, `mod_headers`, `mod_deflate`, `mod_expires`) or Nginx + PHP-FPM.
- **PHP:** PHP 8.1 – 8.3 with extensions: `pdo`, `pdo_sqlite` (default zero-config persistence), `pdo_mysql` (optional for MariaDB/MySQL), `mbstring`, `fileinfo`.
- **Database:** SQLite 3 (default — stores `database/acmesga.sqlite`) or MySQL 8 / MariaDB 10+.
- **Production Entry Point:** `index.php` (`DirectoryIndex index.php` is configured in `.htaccess`; no competing `index.html` exists in the PHP root).

---

## 2. Deployment Steps (College Hosting Administrator)

1. **Back Up Existing Content:**
   If `https://www.jiscollege.ac.in/ACMESGA/` or `/ACMESGA-2027/` already exists on the server, rename or archive the existing directory first (e.g. `ACMESGA_backup_YYYYMMDD`).
2. **Extract Production Archive:**
   Upload and extract `ACMESGA_2027_Website_Final_Production.zip` so its contents sit inside your web document root subdirectory (`/ACMESGA-2027/` or `/ACMESGA/`).
3. **Configure Environment Variables:**
   Copy `.env.example` to `.env` inside the deployed folder and configure:
   - `ACMESGA_ENV=production`
   - `ACMESGA_BASE_PATH=/ACMESGA-2027` (or `/ACMESGA`, or blank for auto-detection)
   - `ACMESGA_CANONICAL_BASE=https://www.jiscollege.ac.in/ACMESGA-2027` (set only once final public URL is active)
   - `ACMESGA_ADMIN_USER` and `ACMESGA_ADMIN_PASS_HASH` (generate via `php -r "echo password_hash('STRONG_PASSWORD', PASSWORD_DEFAULT);"`)
   - `ACMESGA_DB_DRIVER=sqlite` (or `mysql` with `ACMESGA_DB_HOST`, `ACMESGA_DB_NAME`, `ACMESGA_DB_USER`, `ACMESGA_DB_PASS`).
4. **Directory Permissions:**
   Ensure the web server user can write to `database/` and `uploads/`:
   ```sh
   chmod 750 database uploads uploads/manuscripts uploads/receipts
   ```
5. **Apache Verification & Macro-Enabled Template Headers:**
   Verify `.htaccess` rules are active (`AllowOverride All` in Apache vhost) so `config/`, `database/`, `includes/`, and `.env` return HTTP `403 Forbidden` if requested directly, and ensure `mod_headers` is enabled so `assets/downloads/splnproc2311_mac.docm` is served with `Content-Disposition: attachment`, MIME type `application/vnd.ms-word.document.macroEnabled.12`, and `X-Content-Type-Options: nosniff`.
   *(If deploying on Nginx instead of Apache, add `location ~* /(config|database|includes|backups|source_materials|scripts|documentation|tests)/ { deny all; }` and `try_files $uri $uri/ /ACMESGA-2027/index.php?$query_string;`.)*
6. **External Links Check Before Going Live:**
   Confirm that the external Reviewer Google Form (`https://forms.gle/6rHZQkwgzc9CTjSF8`) permissions match organizing committee expectations (currently displays `"Sign in to continue"` to signed-out visitors) and confirm *Advances in Engineering Research* compatibility of `splnproc2311_mac.docm`.

---

## 3. Separate Static Build Option (`delivery/static/`)

If an institutional staging server does not have PHP enabled, `delivery/static/` contains a synchronized pure HTML/CSS/JS build (`index.html`, countdown, tracks search/filter, 12-combination fee calculator, official poster modal, downloads).  
**Limitation:** Static builds do not execute `api/contact.php`, SQLite persistence, or the `admin/` console; contact links route to `mailto:acmesga@jiscollege.ac.in`.

---

## 4. Rollback Instructions

1. Rename the deployed directory (e.g. `mv ACMESGA-2027 ACMESGA-2027_disabled`).
2. Restore the pre-deployment backup folder (`mv ACMESGA_backup_YYYYMMDD ACMESGA-2027`).
3. Clear any reverse-proxy/CDN cache.
