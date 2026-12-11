# ACMESGA 2027 — Test & Verification Report

**Test Date:** 2026-12-11  
**Workspace:** `/Users/saptarshimajumder/Desktop/acmega_website`  
**Branch:** `redesign-2027-final`  
**Server Tested:** `http://localhost:8080/` (`./scripts/start-local.sh --static` serving `delivery/static/`)  

---

## 1. Execution Status Summary

| Category | Status | Scope / Notes |
| :--- | :--- | :--- |
| Automated QA Suite (`tests/run_qa_checks.py`) | **PASSED (1066 / 1066)** | Track order, dates, 12 fee combos, footer/copyright audit, legacy asset purge, HTTP 200 static routes, SQLite schema, ZIP contents |
| CMT QR Code Decoding (macOS CoreImage) | **PASSED** | `cmt-submission-qr.png` & `acmesga-official-poster.png` both decode to exact CMT URL with `ReturnUrl` |
| Responsive Browser QA (`320px–1920px`) | **PASSED** | 9 viewports × 4 key pages tested in Playwright Chromium; zero document horizontal overflow |
| Interactive Browser Functional QA | **PASSED** | Countdown toggle, track search/filter, 12 fee calculator combos, lightbox zoom/close, FAQ accordion, mobile drawer |
| Static Assets & Broken Link Audit | **PASSED** | 13 pages loaded HTTP `200 OK`, `0` console errors, `0` failed asset requests (`fonts.googleapis.com` origin blocked in isolated sandbox) |
| PHP Runtime, `php -l`, `api/*`, `admin/*` Live Execution | **BLOCKED (Missing PHP Binary)** | `php` & Homebrew are not installed on macOS 27.2.1 (`arm64`); Homebrew requires administrator password (`sudo`) |
| Lighthouse Scores & Safari/Firefox/Edge Runs | **NOT TESTED** | Node/Lighthouse not installed; browser QA ran in headless Playwright Chromium |

---

## 2. Automated Verification Suite (`tests/run_qa_checks.py`)

Command executed after all code/asset/CSS/JS edits and final rebuild:

```zsh
/Library/Frameworks/Python.framework/Versions/3.14/bin/python3 tests/run_qa_checks.py
```

- **Result:** `QA SUMMARY: 1066 PASSED, 0 FAILED` (exit code `0`)
- **Verified Assertions:**
  - Exact track sequence 01–05 matches `ACMESGA_2027_Official_poster.pdf`.
  - Exact 4 important dates (`31 January 2027`, `15 February 2027`, `15 March 2027`, `23–24 April 2027`).
  - Zero occurrences of `"© 2027 JIS College of Engineering"` across all 14 `delivery/static/*.html` files and all PHP templates (`includes/`, `*.php`).
  - `"Maintained by Saptarshi Majumder"` and `https://www.linkedin.com/in/saptarshi-majumder-061b15267` verified in every static page and `includes/footer.php`.
  - Zero legacy references (`crc press`, `scopus`, `web of science`, `third international conference of`, `3rd international conference of`) in current 2027 pages.
  - All internal links, stylesheet paths, scripts, logos, poster images, and 5 downloadable resources exist on disk and return HTTP `200 OK`.
  - `database/schema.sql` loads cleanly in SQLite 3.54.0 and accepts test insert/query operations across all 5 tables.
  - `delivery/production/ACMESGA_2027_Website_Final_Production.zip` contains `index.php` and `.htaccess` without any conflicting root `index.html`, `.DS_Store`, `__MACOSX`, `.env`, or `.sqlite` files.

---

## 3. QR Code Verification (macOS CoreImage `CIDetectorTypeQRCode`)

Both the standalone QR asset and the full rendered official poster image were decoded using Apple CoreImage:

- `assets/images/cmt-submission-qr.png` -> `https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex`
- `assets/images/acmesga-official-poster.png` -> `https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex`

---

## 4. Browser Functional & Responsive Verification (`http://localhost:8080/`)

### 4.1 Page Loads & Assets
All 13 public static pages returned HTTP `200 OK` with `0` console errors, `0` uncaught page errors, and `0` failed local asset loads:
- `index.html`, `about.html`, `call-for-papers.html`, `dates.html`, `participants.html`, `register.html`, `submit.html`, `committee.html`, `speakers.html`, `programme.html`, `downloads.html`, `venue-contact.html`, `archive.html`.
- *(Note: External Google Fonts stylesheet `https://fonts.googleapis.com` was blocked by the browser sandbox origin filter in the automated tester; system sans-serif fallback rendered cleanly with no layout impact.)*

### 4.2 Viewport Matrix (9 Widths × 4 Core Pages)
Tested `index.html`, `register.html`, `committee.html`, and `downloads.html` at:
`320×844`, `360×844`, `390×844`, `414×844`, `768×900`, `1024×900`, `1280×900`, `1440×900`, `1920×900`.
- **Result:** `0px` horizontal document overflow (`scrolledX: 0`) at every tested viewport width. Fee tables on mobile (`320–414px`) scroll horizontally inside their dedicated responsive wrapper without stretching `html` or `body`.

### 4.3 Interactive Features Verified
1. **Countdown Timer (`index.html`):**
   - Full Paper Submission (`31 JAN 2027`): rendered positive Days/Hours/Minutes/Seconds (`51d 11h 08m 26s` at test time).
   - Switching to Conference Commencement (`23 APR 2027`): dynamically updated (`132d 20h 07m 26s`).
2. **Technical Tracks Search & Filter (`index.html`):**
   - Verified Track 01–05 exact labels and sequence.
   - Search `"Medical"` -> `"Showing 1 of 5 official tracks"`; `Clear` -> `"Showing 5 of 5 official tracks"`.
   - Category pill `"Signal & Medical"` -> `"Showing 1 of 5 official tracks"`; `"All Tracks (5)"` -> `"Showing 5 of 5 official tracks"`.
3. **Registration Fee Calculator — All 12 Combinations (`register.html`):**
   - Industry (Author) · India · Early Bird -> `₹12,000 INR`
   - Industry (Author) · India · Late -> `₹15,000 INR`
   - Industry (Author) · Other Countries · Early Bird -> `$300 USD`
   - Industry (Author) · Other Countries · Late -> `$400 USD`
   - Academics (Author) · India · Early Bird -> `₹9,000 INR`
   - Academics (Author) · India · Late -> `₹10,000 INR`
   - Academics (Author) · Other Countries · Early Bird -> `$150 USD`
   - Academics (Author) · Other Countries · Late -> `$275 USD`
   - Non-Author or Attendee · India · Early Bird -> `₹1,000 INR`
   - Non-Author or Attendee · India · Late -> `₹1,000 INR`
   - Non-Author or Attendee · Other Countries · Early Bird -> `$100 USD`
   - Non-Author or Attendee · Other Countries · Late -> `$100 USD`
4. **Official Poster Lightbox:** Opens modal (`642.86×642.86px`), scales on `"Zoom In (150%)"` (`964.29×964.29px`), resets on `"Reset Zoom (100%)"`, and hides cleanly on `"Close ✕"`.
5. **FAQ Accordion:** Verified `aria-expanded` toggles `"false"` <-> `"true"` and answer body opens smoothly.
6. **Mobile Navigation Drawer (`390×844`):**
   - Initial QA detected overlap between `#mobile-drawer` (`top: 64px`) and `.site-header`/`.top-bar`.
   - Fixed via dynamic `header.getBoundingClientRect().bottom` offset in `assets/js/main.js` and top border styling in `assets/css/theme.css`.
   - **Re-test Verified:** `.top-bar` (`y: 0..116`) completely uncovered, `.site-header` (`y: 116..181`) intact, `#mobile-drawer` (`y: 181..844`) flush underneath, `"CONFERENCE"` (`y: 215.6`) and `"Home"` (`y: 240.2`) completely visible and clickable.

---

## 5. Screenshots Captured

All screenshots are stored under `delivery/screenshots/`:
- **Desktop (`1440×900`):** `homepage-hero-countdown.png`, `technical-tracks.png`, `important-dates.png`, `registration-fees.png`, `fee-calculator.png`, `participants.png`, `committees.png`, `speakers.png`, `official-poster.png`, `publication-downloads.png`, `venue-contact.png`, `footer-credit.png`
- **Mobile (`390×844`):** `homepage-hero.png`, `mobile-navigation.png`, `technical-tracks.png`, `fees-calculator.png`, `committees.png`, `footer-credit.png`

---

## 6. Blocked / Untested Items Requiring Post-Install or Staging Verification

1. **Full-Stack PHP Runtime (`php -l`, `php -S`, `api/contact.php`, `admin/*`):** Could not run locally because PHP and Homebrew are missing on this Mac (`27.2.1`, `arm64`) and installing Homebrew requires the user's macOS admin password. Once the user installs PHP (`brew install php`) or extracts `ACMESGA_2027_Website_Final_Production.zip` on the college PHP/Apache server, verify `index.php`, contact inquiry POST persistence, admin authentication, and Apache subdirectory `.htaccess` rules.
2. **Real Physical Device Testing & Lighthouse Audit:** Mobile testing was performed using Playwright Chromium device emulation (`320–414px`) rather than physical iOS/Android hardware or Safari/Firefox/Edge browsers.
