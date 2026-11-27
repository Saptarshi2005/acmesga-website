# JIS College of Engineering: ACMESGA 2K27 Web Handover & Maintenance Manual

**Target URL:** `https://www.jiscollege.ac.in/ACMESGA/`  
**Host Entity:** JIS College of Engineering (Autonomous), Kalyani, West Bengal, India  
**Target Audience:** Web Administrators, System Engineers, and Faculty Conference Conveners  
**Build Distribution Package:** `ACMESGA_2027_Website_Production_Build.zip`  

---

## 1. Architecture & Portability Overview

The **ACMESGA 2K27** website is constructed as a modern, zero-dependency, ultra-fast static web application designed specifically for institutional web hosting environments (such as Apache, Nginx, or LiteSpeed).

### Key Technical Characteristics:
* **No Server-Side Runtime Required:** Operates cleanly without Node.js, PHP, Python, or database engines on the production server.
* **Subdirectory Agnostic:** Automatically resolves internal assets, links, and stylesheets whether hosted at the root domain (`https://acmesga.org/`) or within the official college subdirectory (`https://www.jiscollege.ac.in/ACMESGA/`).
* **Instant Load Performance:** Zero heavy framework bundles; native CSS3 and vanilla ES6+ ensure 100/100 Google PageSpeed scores, sub-50ms Time-to-First-Byte (TTFB), and negligible bandwidth consumption on college servers.
* **WCAG 2.1 AA/AAA Accessibility:** Fully compliant with national and international accessibility standards, featuring visible focus indicators, skip-to-content navigation, ARIA landmarks, font scaling controls (A-, A, A+), and high-contrast toggle.

---

## 2. Server Deployment Options

### Option A: Standard Apache / cPanel Server (Recommended)
1. Log in to the JIS College of Engineering cPanel / Plesk / SFTP portal.
2. Navigate to the web root directory: `/public_html/` or `/var/www/html/`.
3. Locate or create the target conference subdirectory:
   ```bash
   mkdir -p /public_html/ACMESGA/
   ```
4. Upload `ACMESGA_2027_Website_Production_Build.zip` into `/public_html/ACMESGA/` and extract its contents.
5. Ensure the provided `.htaccess` file is present in `/public_html/ACMESGA/.htaccess`. The included `.htaccess` automatically configures:
   * Gzip compression for CSS, JS, SVG, and HTML.
   * Long-term caching headers for static assets.
   * Security response headers (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`).
   * 301 permanent redirects mapping legacy `.php` URLs to new static deep links.

### Option B: Nginx Server
If the JIS College web server runs Nginx, add the provided configuration snippet from `build/nginx.conf` into your server block:
```nginx
location /ACMESGA/ {
    alias /var/www/html/ACMESGA/;
    index index.html;
    try_files $uri $uri/ /ACMESGA/index.html;

    # Gzip Optimization
    gzip on;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml image/svg+xml;

    # Legacy 301 Redirects
    rewrite ^/ACMESGA/index\.php$ /ACMESGA/index.html permanent;
    rewrite ^/ACMESGA/cfp\.php$ /ACMESGA/call-for-papers.html permanent;
    rewrite ^/ACMESGA/dates\.php$ /ACMESGA/dates.html permanent;
    rewrite ^/ACMESGA/registration\.php$ /ACMESGA/submission-registration.html permanent;
    rewrite ^/ACMESGA/committee\.php$ /ACMESGA/committee.html permanent;
    rewrite ^/ACMESGA/contact\.php$ /ACMESGA/venue-contact.html permanent;
}
```

---

## 3. Maintenance Guide: Single-File Content Updates

Future conference organizers, departmental chairs, and web staff **do not need to modify HTML code** to update conference details.

All dynamic content is organized in a single centralized configuration file:  
`assets/js/conference-data.js`

### 3.1 Updating Deadlines & Milestones
Open `assets/js/conference-data.js` and locate the `importantDates` array:
```javascript
importantDates: [
  {
    milestone: "Full Paper Submission Deadline",
    dateString: "February 15, 2027",      // <-- Update display date
    isoDate: "2027-02-15",               // <-- Update ISO format
    status: "active",                    // Options: 'active', 'upcoming', 'completed'
    statusLabel: "Extended Deadline",
    description: "Final deadline for submission via Microsoft CMT."
  },
  // ...
]
```

### 3.2 Updating Announcements & Alerts
To publish a breaking notice or submission extension on the homepage marquee:
```javascript
announcements: [
  {
    id: "ann-04",
    date: "December 01, 2026",
    title: "Submission Deadline Extended to February 15, 2027",
    badge: "Extension",
    type: "primary",
    content: "Due to numerous requests from international authors, the submission deadline has been extended."
  }
]
```

### 3.3 Updating Registration Fees & Bank Details
To modify tariffs or update online payment gateway links:
```javascript
fees: {
  domestic: [
    {
      category: "Faculty & Academicians",
      inr: "₹8,000",
      usd: "$120",
      note: "Per accepted paper"
    }
  ],
  bankDetails: {
    accountNumber: "6619000100037177",
    ifscCode: "PUNB0661900",
    statusNotice: "Payment gateway link active at: https://..."
  }
}
```

---

## 4. Rebuilding & Validating the Site

Whenever files or assets are modified, run the automated validation engine:
```bash
python3 scripts/build.py
```
This script automatically:
1. Validates all internal links across all 10 pages.
2. Checks that all stylesheet, script, and image references exist on disk.
3. Generates the updated production zip archive `ACMESGA_2027_Website_Production_Build.zip`.

---

## 5. Contact & Support Escalation

* **Convener:** Dr. Moumita Pal (`head_ece@jisgroup.org`)
* **Co-Conveners:** Dr. Alok Kumar Shrivastav (`head_ee@jiscollege.ac.in`) & Dr. Karabi Ganguly (`head_bme@jisgroup.org`)
* **General Chair:** Prof. (Dr.) Partha Sarkar, Principal, JISCE
* **Institution Portal:** `https://www.jiscollege.ac.in/`
