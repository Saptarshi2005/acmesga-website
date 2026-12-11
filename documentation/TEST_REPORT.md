# ACMESGA 2027 — Test & Verification Report

**Test Date:** 2026-12-11  
**Workspace:** `/Users/saptarshimajumder/Desktop/acmega_website`  
**Branch:** `redesign-2027-final`  
**Server Tested:** `http://localhost:8080/` (`./scripts/start-local.sh --static` serving `delivery/static/`)  

---

## 1. Execution Status Summary

| Category | Status | Scope / Notes |
| :--- | :--- | :--- |
| Automated QA Suite (`tests/run_qa_checks.py`) | **PASSED (1212 / 1212)** | 8-tier hierarchy 01–08 order, DOCM SHA-256 integrity, zero LaTeX/Copyright Transfer Form assets/links, Reviewer Google Form URL, 12 fee combos, footer checks, ZIP hygiene, HTTP 200 static routes |
| Committee Data Diff (`committee_baseline_snapshot.json` vs `config/conference.json`) | **PASSED (39 / 39 Preserved)** | 0 unauthorized additions, removals, spelling, role, designation, affiliation, bio, or photo changes |
| `splnproc2311_mac.docm` SHA-256 & OOXML Check | **PASSED** (`clamscan` N/A) | `105,952 B`, SHA-256 `5f65f0c2103805bf7344f6c92d8ba64b39de5c32e5b0f965702cd1146f87b2f8` exact match across source, download dir & ZIP |
| Responsive Browser QA (`320px–1920px`) | **PASSED** | Zero document overflow across all 9 viewports (`committee.html`, `downloads.html`, `submit.html`, `index.html`, `register.html`) |
| Committee Hierarchy & Filter Browser QA | **PASSED** | Exact vertical `y` sequence `01`–`08`, all filter chips (`All Sections`, `01`–`08`), search `"Moumita"` (`1 of 40`) |
| Downloads & Reviewer CTA Regression QA | **PASSED** | `downloads.html` balanced 3-card `.docm` UI (`Download Manuscript Template`), `submit.html`, `#reviewers`, footer credit, countdown, tracks, fee calculator |
| External Google Form Check (`https://forms.gle/6rHZQkwgzc9CTjSF8`) | **VERIFIED WITH FINDING** | Resolves HTTP 200 to `Reviewer Application form (ACMESGA2K27)`; displays `"Sign in to continue"` gate for anonymous users |
| Live PHP Runtime (`php -l`, `php -S`, `api/*`, `admin/*`) | **BLOCKED (Missing PHP Binary)** | `php` & Homebrew not installed on macOS 27.2.1 (`arm64`; Homebrew requires admin `sudo` approval) |
| Lighthouse Scores & Safari/Firefox/Edge Runs | **NOT TESTED** | Automated browser QA ran in headless Playwright Chromium; Safari/Firefox/Lighthouse not installed/configured |

---

## 2. Automated Verification (`tests/run_qa_checks.py`)
- **Result:** `QA SUMMARY: 1212 PASSED, 0 FAILED` (exit `0`)
- Verified verbatim SHA-256 of `splnproc2311_mac.docm` both in `assets/downloads/` and packed inside `delivery/production/ACMESGA_2027_Website_Final_Production.zip`.
- Verified complete absence of `ACMESGA_2027_LaTeX_Template.zip`, `ACMESGA_2027_Copyright_Transfer_Form.pdf`, `ACMESGA_2027_Paper_Template_Word.docx`, and obsolete copy across all 14 static HTML files, PHP pages, and production ZIP.
- Verified exact `<h2 class="committee-tier-title">01.` through `08.` ordering in both `committee.php` and `delivery/static/committee.html`.
- Verified `https://forms.gle/6rHZQkwgzc9CTjSF8` present in `config/conference.json`, PHP templates (`index.php`, `committee.php`, `submit.php`, `includes/footer.php`), and compiled static HTML (`index.html`, `committee.html`, `submit.html`).
- Verified `assets/downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf` mentions `splnproc2311_mac.docm` and `forms.gle/6rHZQkwgzc9CTjSF8` with zero LaTeX or Copyright Transfer Form text.

---

## 3. Browser Functional & Responsive Verification (`http://localhost:8080/`)

### 3.1 Committee Page (`committee.html`)
- **Viewports Checked (`hasOverflow: false` at all 9):** `320×844`, `360×844`, `390×844`, `414×844`, `768×900`, `1024×900`, `1280×900`, `1440×900`, `1920×900`.
- **Verified Section Heading `y` Order (`1440×900`):** `01. Chief Patron` (`y=614`) -> `02. Patrons` (`y=883`) -> `03. Conference General Chair` (`y=1264`) -> `04. Conference Programme Chair` (`y=1533`) -> `05. International Advisory Board` (`y=1801`) -> `06. National Advisory Board` (`y=2314`) -> `07. Conference Proceedings Editors` (`y=3303`) -> `08. Conveners` (`y=3548`).
- **Interactive Filtering:** Chips `01. Chief Patron` (`1 of 40`), `07. Proceedings Editors` (`1 of 40` status card), `08. Conveners` (`3 of 40`), `All Sections (01–08)` (`40 of 40`), search `"Moumita"` (`1 of 40`).
- *(Transient asset note: Python's single-threaded `SimpleHTTP/0.6` intermittently reset 1 simultaneous image connection on `christian_rehtanz.jpg` during bulk rapid parallel requests, while Step 2 clean load and Step 60 direct fetch both returned `HTTP 200 OK`.)*

### 3.2 Downloads & Submissions (`downloads.html` & `submit.html`)
- `0` DOM or visible-text occurrences of `LaTeX`, `Copyright Transfer Form`, or `ACMESGA_2027_Paper_Template_Word.docx`.
- **`Springer Nature Manuscript Template`** card displays `"Microsoft Word — Macro-enabled Document (.docm)"` and **`Download Manuscript Template`** linking to `assets/downloads/splnproc2311_mac.docm` (`HTTP 200 OK`, `103 KB`).

### 3.3 Call for Reviewers, External Google Form & Regression (`index.html`, `register.html`)
- `#reviewers` card and Footer `"Apply as a Reviewer ↗"` links point to `https://forms.gle/6rHZQkwgzc9CTjSF8` with `target="_blank" rel="noopener noreferrer"`.
- **Google Form Check (No submission made):** Redirects (`HTTP 200`) to `https://docs.google.com/forms/d/e/1FAIpQLSc11DsSOy6LYbzbpFHtW_3acU5dM1QDqAsGqLZ61o0WbJynGw/viewform` titled **`Reviewer Application form (ACMESGA2K27)`**, presenting `"Sign in to continue"` for unauthenticated visitors.
- **Regression Spot-Checks Passed:** Countdown toggle (`Full Paper Submission` <-> `Conference Commencement`), Tracks search (`"Medical"` -> `1 of 5` -> Clear `5 of 5`), Fee Calculator (`Industry+Other+Late` = `$400 USD`, `Academics+India+Early Bird` = `₹9,000 INR`, `Attendee+India+Late` = `₹1,000 INR`), Zero JISCE copyright notice, `Maintained by Saptarshi Majumder` + LinkedIn link (`https://www.linkedin.com/in/saptarshi-majumder-061b15267`).
