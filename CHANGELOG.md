# Changelog — ACMESGA 2027 Website

## [2027.2.0] - 2026-12-11 (`redesign-2027-final`)
### Recovered & Reorganized
- Recovered full codebase and Git history from `https://github.com/Saptarshi2005/acmesga-website` (commit `836b6ca`) into `/Users/saptarshimajumder/Desktop/acmega_website`.
- Created verified timestamped baseline backup (`backups/acmesga_baseline_20261211_120722.tar.gz`) and removed all XAMPP dependencies.
- Added macOS local development scripts (`scripts/check-environment.sh`, `scripts/start-local.sh`, `scripts/stop-local.sh`, `router.php`).

### Redesigned Visual System & Pages
- Implemented dark `#080A08` / `#101310` / `#171A17` & electric lime-green `#A3FF00` / `#76D600` design system (`assets/css/theme.css`) inspired by the ICAEEET 2027 visual reference.
- Standardized header navigation across desktop, tablet, and mobile (`includes/header.php`) with grouped accessible dropdowns and highlighted **Submit Paper** button.
- Rebuilt all public pages (`index.php`, `about.php`, `call-for-papers.php`, `dates.php`, `submit.php`, `register.php`, `participants.php`, `committee.php`, `speakers.php`, `programme.php`, `downloads.php`, `venue-contact.php`, `archive.php`, `submission-status.php`) plus synchronized static HTML output (`delivery/static/`).

### Content, Fees & Footer Compliance
- Standardized title to **3rd International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation (ACMESGA 2027)** (`3rd` superscripted).
- Implemented exact Track 01–05 sequence with live keyword search, category pills, result counts, and expandable subtopics.
- Updated registration fee table and 12-combination interactive calculator strictly to `conference_registration_fee.docx` values; removed unverified bank account details and marked payment instructions/Early Bird cutoff as awaiting institutional confirmation.
- Created dedicated **Participants Guide** (`participants.php`) adapted from the `icrcicn.in` structure.
- Integrated unaltered `ACMESGA_2027_Official_Poster.pdf`, zoomable modal preview, extracted poster logos, and verified Microsoft CMT QR code (`Scan to submit`) alongside direct CMT URL.
- Updated Keynote Speakers (`Keynote and invited speakers will be announced soon.`) and Programme schedule status to prevent fabricated speaker/schedule entries.
- Completely removed `© 2027 JIS College of Engineering. All Rights Reserved.` from all 2027 pages/templates/builds and added discreet centered footer credit `Maintained by Saptarshi Majumder` with verified LinkedIn profile link (`https://www.linkedin.com/in/saptarshi-majumder-061b15267`) recovered from Git commit `9f314d0`.

### Security & Backend Fixes
- Hardened `config/config.php` & `includes/db.php` with `.env` loading, `HttpOnly`/`SameSite=Lax` cookies, CSRF token validation, rate limiting, and honeypot trap.
- Fixed column-name mismatches across `admin/submissions.php`, `admin/registrations.php`, `admin/announcements.php`, and `admin/export.php` (added CSV formula-injection protection and removed hardcoded default password prompts).
