# JIS College Portal Listing Snippets & Legacy URL Redirect Mappings

**Target Subdirectory:** `https://www.jiscollege.ac.in/ACMESGA/`  
**Host Institution:** JIS College of Engineering (Autonomous), Kalyani, West Bengal  

---

## 1. Ready-to-Paste Official College Portal Listing

Copy and paste the appropriate snippet below into the central **JIS College of Engineering official website homepage** (`https://www.jiscollege.ac.in/`), under the *"Conferences & Academic Events"* or *"Latest News & Announcements"* section.

### 1.1 Plain Text & Markdown Format
* **Official Conference Title:**  
  International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation (ACMESGA 2K27)
* **Organized By:**  
  Departments of Electrical Engineering, Electronics & Communication Engineering, and Biomedical Engineering, JIS College of Engineering
* **Dates & Venue:**  
  April 23 – 24, 2027 | Kalyani Campus, West Bengal, India (Hybrid: In-Person & Virtual)
* **Short Description:**  
  Join global researchers and industry leaders for the 3rd edition of ACMESGA. Featuring five interdisciplinary tracks spanning AI & Machine Learning, 5G/6G Networks, Smart Grid Automation, and Medical Instrumentation. Accepted papers will be submitted to Scopus and Web of Science indexed proceedings channels (CRC Press / Taylor & Francis). Submissions close January 31, 2027.
* **Button / Link Label:**  
  Explore ACMESGA 2K27 & Submit Paper
* **Destination URL:**  
  `https://www.jiscollege.ac.in/ACMESGA/`

---

### 1.2 Ready-to-Paste HTML Component Card for College Webmaster

```html
<!-- ACMESGA 2K27 Portal Feature Card (Embed in JIS College Homepage) -->
<div class="jis-event-card" style="border: 1px solid #e2e8f0; border-top: 4px solid #0b2545; border-radius: 10px; padding: 24px; background: #ffffff; box-shadow: 0 4px 6px rgba(0,0,0,0.05); font-family: 'Segoe UI', Roboto, sans-serif; max-width: 650px;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
    <span style="background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 4px 10px; border-radius: 20px; letter-spacing: 0.5px;">
      International Conference 2027
    </span>
    <span style="font-size: 13px; font-weight: 700; color: #059669;">
      ● Call for Papers Open
    </span>
  </div>

  <h3 style="font-size: 19px; font-weight: 800; color: #0b2545; margin: 0 0 8px 0; line-height: 1.3;">
    ACMESGA 2K27: Advances in Communication, Medical Electronics &amp; Smart Grid Automation
  </h3>

  <p style="font-size: 13px; color: #475569; margin: 0 0 14px 0; line-height: 1.5;">
    Hosted by the Departments of EE, ECE &amp; BME at JIS College of Engineering. Exploring AI-driven innovations in energy systems, IoT networks, and biomedical engineering.
  </p>

  <div style="display: flex; gap: 16px; font-size: 12.5px; color: #1e293b; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9;">
    <div><strong>📅 Dates:</strong> April 23–24, 2027</div>
    <div><strong>📍 Venue:</strong> JISCE Kalyani (Hybrid)</div>
    <div><strong>⏳ Deadline:</strong> Jan 31, 2027</div>
  </div>

  <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
    <a href="https://www.jiscollege.ac.in/ACMESGA/" style="background: #0b2545; color: #ffffff; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-size: 13px; font-weight: 700; display: inline-block;">
      Visit Conference Website →
    </a>
    <a href="https://www.jiscollege.ac.in/ACMESGA/call-for-papers.html" style="background: transparent; color: #0b2545; border: 1px solid #cbd5e1; text-decoration: none; padding: 9px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; display: inline-block;">
      Call for Papers
    </a>
  </div>
</div>
```

---

## 2. Legacy URL 301 Permanent Redirect Mappings

To ensure that bookmarks, search engine citations, and previous marketing links to `ACMESGA 2K24` and `ACMESGA 2K26` do not break, configure the following 301 redirects on the college web server.

### 2.1 URL Mapping Matrix

| Legacy Outdated URL | Target Redesigned URL | Rationale & Function |
| :--- | :--- | :--- |
| `/ACMESGA/` or `/ACMESGA/index.php` | `/ACMESGA/index.html` | Conference Homepage & 2027 Overview |
| `/ACMESGA/about.php` | `/ACMESGA/about.html` | Institutional Profile & Tri-Departmental Scope |
| `/ACMESGA/cfp.php` or `/ACMESGA/call_for_paper.php` | `/ACMESGA/call-for-papers.html` | 5 Tracks & Detailed Manuscript Topics |
| `/ACMESGA/dates.php` or `/ACMESGA/important_dates.php` | `/ACMESGA/dates.html` | 2027 Confirmed Deadlines & iCal Export |
| `/ACMESGA/registration.php` or `/ACMESGA/reg.php` | `/ACMESGA/submission-registration.html` | Microsoft CMT Details, Fee Tariff & Bank Details |
| `/ACMESGA/committee.php` or `/ACMESGA/advisory.php` | `/ACMESGA/committee.html` | Patrons, Conveners & International Advisory |
| `/ACMESGA/contact.php` or `/ACMESGA/reach_us.php` | `/ACMESGA/venue-contact.html` | Kalyani Venue, Transit Directions & Contact Desk |
| `/ACMESGA/brochure.pdf` | `/ACMESGA/assets/downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf` | Direct link to official 2027 Brochure |
| `/ACMESGA/2026/` or `/ACMESGA/2024/` | `/ACMESGA/archive.html` | Retrospective Archive for Past Editions |

---

### 2.2 Apache `.htaccess` Rules (Pre-configured in Build)

```apache
# Add within /public_html/ACMESGA/.htaccess
RewriteEngine On
RewriteBase /ACMESGA/

RewriteRule ^index\.php$ index.html [R=301,L]
RewriteRule ^about\.php$ about.html [R=301,L]
RewriteRule ^cfp\.php$ call-for-papers.html [R=301,L]
RewriteRule ^call_for_paper\.php$ call-for-papers.html [R=301,L]
RewriteRule ^dates\.php$ dates.html [R=301,L]
RewriteRule ^important_dates\.php$ dates.html [R=301,L]
RewriteRule ^registration\.php$ submission-registration.html [R=301,L]
RewriteRule ^committee\.php$ committee.html [R=301,L]
RewriteRule ^contact\.php$ venue-contact.html [R=301,L]
RewriteRule ^brochure\.pdf$ assets/downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf [R=301,L]
RewriteRule ^archive\.php$ archive.html [R=301,L]
```
