# ACMESGA 2K27 Website — Deployment & Handover Guide
**3rd International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation**  
**Host Institution:** JIS College of Engineering (Autonomous), Kalyani, West Bengal, India  
**Target URL on College Domain:** `https://www.jiscollege.ac.in/ACMESGA/`  
**Local XAMPP Testing URL:** `http://localhost/ACMESGA/`

---

## 1. Executive Covering Note for College Authorities

```text
To:
The Principal & Web Administration Committee
JIS College of Engineering (Autonomous)
Kalyani, Nadia, West Bengal 741235

Subject: Handover of Redesigned 2027 International Conference Website (ACMESGA 2K27)

Respected Authorities,

We are pleased to deliver the complete, production-ready website package for the 3rd International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation (ACMESGA 2K27 / ACMEmega 2K27).

This redesign replaces the legacy 2025 conference pages with an international, mobile-responsive, and WCAG 2.1 AA/AAA accessible portal built specifically for hosting under https://www.jiscollege.ac.in/ACMESGA/.

Key Improvements:
1. Official Institutional Branding: Integration of the verified JIS College of Engineering logo (from jiscollege.ac.in), crest, and official colors (Navy #001E54 and Emblem Amber #D97706).
2. Two-Tier Academic Navigation: A dedicated branding bar and separate full-width navigation bar that eliminates header crowding on laptops, tablets, and phones.
3. Dual-Mode Deployment: Can be hosted as a lightweight portable static site (HTML/CSS/JS) or as a full-stack PHP application with MySQL/SQLite database for author manuscript submissions, delegate registration receipts, and an executive administration desk.
4. Comprehensive Research Tracks & Downloads: Interactive milestone timeline, 5 technical tracks, and verified downloadable assets (Call for Papers PDF, Word & LaTeX paper templates, and academic copyright transfer form).
5. Committee Portraits & Publication Channel: High-resolution portraits for conference leadership, conveners, and advisory board; official integration of **Atlantis Press, part of Springer Nature** with official vector lockup.

Please review the attached package and authorize public domain activation according to your deployment schedule.

Sincerely,
Senior Frontend Developer & UI/UX Specialist
Antigravity Pair-Programming Team
```

---

## 2. Server Requirements & Upload Location

### Production College Server
- **Web Server:** Apache 2.4+ (or Nginx) with `mod_rewrite`, `mod_deflate`, and `mod_headers` enabled.
- **PHP Version (If using Full-Stack features):** PHP 8.0 to 8.3 with `pdo_mysql` or `pdo_sqlite`.
- **Target Directory:**
  Upload the unpacked files into the `/ACMESGA/` directory under your web root:
  - Apache / cPanel default: `/public_html/ACMESGA/` or `/var/www/html/ACMESGA/`
  - Ensure `index.html` (or `index.php`) is located directly inside the `/ACMESGA/` directory.

### Local XAMPP Testing Environment
- **XAMPP Document Root:**
  - **macOS:** `/Applications/XAMPP/xamppfiles/htdocs/ACMESGA/`
  - **Windows:** `C:\xampp\htdocs\ACMESGA\`
  - **Linux:** `/opt/lampp/htdocs/ACMESGA/`
- **Working Local URL:** `http://localhost/ACMESGA/`

---

## 3. Apache Configuration & Legacy URL Redirection

The package includes an optimized `.htaccess` file configured specifically for the `/ACMESGA/` subdirectory:

```apache
RewriteEngine On
RewriteBase /ACMESGA/

# Security Headers
<IfModule mod_headers.c>
  Header set X-Content-Type-Options "nosniff"
  Header set X-Frame-Options "SAMEORIGIN"
  Header set X-XSS-Protection "1; mode=block"
  Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Gzip Compression
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json image/svg+xml
</IfModule>

# Cache Expirations
<IfModule mod_expires.c>
  ExpiresActive On
  ExpiresByType image/png "access plus 1 month"
  ExpiresByType image/jpeg "access plus 1 month"
  ExpiresByType image/svg+xml "access plus 1 month"
  ExpiresByType text/css "access plus 1 week"
  ExpiresByType application/javascript "access plus 1 week"
  ExpiresByType application/pdf "access plus 1 month"
</IfModule>

# Legacy 301 Permanent Redirects (Old Pages -> 2027 Deep Links)
RewriteRule ^cfp\.php$ call-for-papers.html [R=301,L]
RewriteRule ^dates\.php$ dates.html [R=301,L]
RewriteRule ^registration\.php$ submission-registration.html [R=301,L]
RewriteRule ^committee\.php$ committee.html [R=301,L]
RewriteRule ^contact\.php$ venue-contact.html [R=301,L]
RewriteRule ^brochure\.pdf$ assets/downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf [R=301,L]
```

---

## 4. Verification Checklist After Upload

1. **Homepage Loading:** Navigate to `https://www.jiscollege.ac.in/ACMESGA/` (or `http://localhost/ACMESGA/`). Verify that the official JIS College of Engineering logo renders crisply with no horizontal or vertical overflow.
2. **Navigation Links:** Click across each section (**About**, **Call for Papers**, **Important Dates**, **Submission & Fees**, **Programme**, **Committee**, **Venue & Contact**, **Downloads**, **Archive**).
3. **Download Verification:** In the **Downloads** section, test downloading:
   - Call for Papers Brochure (`.pdf`)
   - Word Paper Template (`.docx`)
   - LaTeX Template (`.zip`)
   - Copyright Transfer Agreement (`.pdf`)
4. **Mobile Responsiveness:** Resize the browser window below 1080px and 640px (or open on a smartphone). Confirm that the mobile drawer opens smoothly upon tapping the hamburger icon, and all links work.
5. **Accessibility Controls:** Test the **Contrast** toggle and **A- / A / A+** font scaling buttons on the right side of the header.

---

## 5. Rollback Procedure

If you ever need to revert to the previous conference edition:
1. Maintain a backup copy of your previous directory as `/ACMESGA_backup_YYYYMMDD/`.
2. To rollback, rename the current `/ACMESGA/` folder to `/ACMESGA_2027_draft/` and restore `/ACMESGA_backup_YYYYMMDD/` to `/ACMESGA/`.
3. Flush any server-side opcode or CDN cache (e.g. Cloudflare / LiteSpeed).

---

## 6. Outstanding Content Approvals (Pre-Publication Checklist)

Before public launch, the college authorities should review and confirm:
1. **CMT / EasyChair Submission Link:** Once the Microsoft CMT or EasyChair portal URL is activated for the 2027 edition, update the submission button link.
2. **Bank Account Details:** Confirm the beneficiary account number, IFSC, and UPI ID for Indian delegates (currently assigned to JIS College of Engineering, PNB Kalyani).
3. **Keynote Speaker Final Availability:** Confirm the travel itinerary and dates for the 4 international keynote speakers.
4. **Conference Proceedings Agreement:** Finalize the publisher contract with **Atlantis Press, part of Springer Nature** before advertising the final proceedings series/volume code. Note: the legacy conference brochure files should be re-distributed once formal contract signing is completed.
