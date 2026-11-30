# ACMESGA 2027 Website — Deployment & Handover Guide
**Third International Conference of Advances in Communication, Medical Electronics and Smart Grid Automation**  
**Host Institution:** JIS College of Engineering (Autonomous), Kalyani, West Bengal, India  
**Target URL on College Domain:** `https://www.jiscollege.ac.in/ACMESGA/` or `https://www.jiscollege.ac.in/ACMESGA-2027/`  
**Local XAMPP Testing URL:** `http://localhost/ACMESGA/`  
**Release Package:** `ACMESGA_2027_Website_Production.zip`

---

## 1. Executive Covering Note for College Authorities

```text
To:
The Principal & Web Administration Committee
JIS College of Engineering (Autonomous)
Kalyani, Nadia, West Bengal 741235

Subject: Handover of the Official ACMESGA 2027 Conference Website Package

Respected Authorities,

We are pleased to deliver the complete, production-ready website package for the Third International Conference of Advances in Communication, Medical Electronics and Smart Grid Automation (ACMESGA 2027).

This release is fully aligned with the official ACMESGA 2027 conference poster and brochure. It is production-tested for deployment under Apache / XAMPP (both in a subdirectory such as /ACMESGA/ or /ACMESGA-2027/ and at the site root).

Key Highlights & Verified Specifications:
1. Conference Title & Schedule:
   - Full Title: Third International Conference of Advances in Communication, Medical Electronics and Smart Grid Automation
   - Short Name: ACMESGA 2027
   - Dates: 23–24 April 2027 | Mode: Hybrid (In-Person at JISCE Kalyani & Online Virtual)
   - Organizers: Departments of Electronics & Communication Engineering (ECE), Electrical Engineering (EE), and Biomedical Engineering (BME), JIS College of Engineering
2. Approved Conference Tracks (Exact Order 1–5):
   - Track 1: Device, Communication & Sensor Networks (Dept. of ECE)
   - Track 2: Energy Engineering & Autonomous System (Dept. of EE)
   - Track 3: Signal Processing & Medical Electronics (Dept. of BME)
   - Track 4: AI & ML & Mathematical Models (ECE & CSE Collaboration)
   - Track 5: Recent Trends in Science and Technology (Interdisciplinary)
3. Microsoft CMT Paper Submission Integration:
   - Official Direct Login URL: https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex
   - Scannable QR Code: High-resolution "Scan to submit" QR code verified from the official poster and embedded on the submission page beside the clickable direct action button for desktop and mobile authors.
4. Committee Leadership:
   - General Chair: Prof. (Dr.) Partha Sarkar, Principal, JISCE
   - Convener: Dr. Moumita Pal, Head of ECE (head_ece@jisgroup.org)
   - Co-Conveners: Dr. Alok Kumar Shrivastav, Head of EE & Dr. Karabi Ganguly, Head of BME
   - Verified portraits for Chief Patron Sardar Taranjit Singh, Patrons, Conveners, and International Advisory Board.
5. Publisher & Indexing Compliance:
   - Proceedings: Advances in Engineering Research, published by Atlantis Press, part of Springer Nature.
   - Exact Approved Wording: "Accepted and presented papers will be submitted for consideration by Atlantis Press, part of Springer Nature, subject to the publisher’s scope and quality requirements." No guaranteed indexing claims exist on 2027 pages.
6. Downloads Center:
   - Official Call for Papers Poster / Flyer PDF & High-Res PNG (ACMESGA_2027_Call_For_Papers_Flyer.pdf)
   - Comprehensive 6-Page Conference Brochure (ACMESGA_2027_Call_For_Papers_Brochure.pdf)
   - Word (.docx) & LaTeX (.zip) manuscript preparation templates
   - Official Author Copyright Transfer Agreement (.pdf)

Package Deliverable:
ACMESGA_2027_Website_Production.zip (Clean release without OS artifacts, ready for unzipping into htdocs).

Sincerely,
Senior Web Development Team
JIS College of Engineering ACMESGA Technical Committee
```

---

## 2. Server Requirements & Upload Location

### Production College Server
- **Web Server:** Apache 2.4+ (or Nginx) with `mod_rewrite`, `mod_deflate`, and `mod_headers` enabled.
- **PHP Version (If using Full-Stack features):** PHP 8.0 to 8.3 with `pdo_mysql` or `pdo_sqlite`.
- **Target Directory:**
  Upload the unpacked files into the `/ACMESGA/` (or `/ACMESGA-2027/`) directory under your web root:
  - Apache / cPanel default: `/public_html/ACMESGA/` or `/var/www/html/ACMESGA/`
  - Ensure `index.html` and `index.php` are located directly inside the `/ACMESGA/` directory.

### Local XAMPP Testing Environment
- **XAMPP Document Root:**
  - **Windows:** `C:\xampp\htdocs\ACMESGA\`
  - **macOS:** `/Applications/XAMPP/xamppfiles/htdocs/ACMESGA/`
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

1. **Homepage Loading:** Navigate to `https://www.jiscollege.ac.in/ACMESGA/` (or `http://localhost/ACMESGA/`). Verify that the official JIS College of Engineering logo and crest render crisply with no horizontal or vertical overflow.
2. **Navigation Links:** Click across each section (**About**, **Call for Papers**, **Important Dates**, **Submission & Fees**, **Programme**, **Committee**, **Venue & Contact**, **Downloads**, **Archive**).
3. **Microsoft CMT & QR Code:**
   - Verify the "Open Microsoft CMT" button navigates to:  
     `https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex`
   - Test scanning the "Scan to submit" QR code with a mobile smartphone camera; it opens the Microsoft CMT portal directly.
4. **Conference Tracks:** Confirm Track 1 through 5 order:
   1. Device, Communication & Sensor Networks
   2. Energy Engineering & Autonomous System
   3. Signal Processing & Medical Electronics
   4. AI & ML & Mathematical Models
   5. Recent Trends in Science and Technology
5. **Download Verification:** In the **Downloads** section, test downloading:
   - Official Call for Papers Poster / Flyer (`.pdf` and `.png`)
   - Comprehensive Conference Brochure (`.pdf`)
   - Word Paper Template (`.docx`)
   - LaTeX Template (`.zip`)
   - Copyright Transfer Agreement (`.pdf`)
6. **Mobile Responsiveness:** Confirm that the mobile drawer opens smoothly upon tapping the hamburger icon, and all touch targets are at least 48px.
7. **Accessibility Controls:** Test the **Contrast** toggle and **A- / A / A+** font scaling buttons on the right side of the header.

---

## 5. Rollback Procedure

If you ever need to revert to the previous conference edition:
1. Maintain a backup copy of your previous directory as `/ACMESGA_backup_YYYYMMDD/`.
2. To rollback, rename the current `/ACMESGA/` folder to `/ACMESGA_2027_draft/` and restore `/ACMESGA_backup_YYYYMMDD/` to `/ACMESGA/`.
3. Flush any server-side opcode or CDN cache (e.g. Cloudflare / LiteSpeed).
