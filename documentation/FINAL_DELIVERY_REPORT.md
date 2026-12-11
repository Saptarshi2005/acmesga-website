# ACMESGA 2027 — Final Delivery & Handover Report

**Conference:** 3rd International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation (**ACMESGA 2027**)  
**Organizers:** Departments of ECE, EE & BME, JIS College of Engineering, Kalyani, Nadia, West Bengal, India  
**Delivered By:** Engineering / Full-Stack Implementation Handover  
**Date:** 2026-12-11  

---

## 1. Deliverable Paths & Key Coordinates

- **Primary Project Workspace:** `/Users/saptarshimajumder/Desktop/acmega_website`
- **Git Repository & Branch:** `https://github.com/Saptarshi2005/acmesga-website` · Branch: `redesign-2027-final`
- **Production Deployment ZIP:** `/Users/saptarshimajumder/Desktop/acmega_website/delivery/production/ACMESGA_2027_Website_Final_Production.zip` (`3,996,878` bytes / `3,903 KB`, `75` verified entries)
- **Static Fallback ZIP:** `/Users/saptarshimajumder/Desktop/acmega_website/delivery/production/ACMESGA_2027_Static_Preview_Build.zip` (`3,994,195` bytes / `3,900 KB`, `51` verified entries; static HTML/CSS/JS only)
- **Synchronized Static Preview Build:** `/Users/saptarshimajumder/Desktop/acmega_website/delivery/static/` (`14` HTML pages)
- **Baseline Pre-Redesign Backup Archive:** `/Users/saptarshimajumder/Desktop/acmega_website/backups/acmesga_baseline_20261211_120722.tar.gz` (`81,220,896 bytes`, `345` entries)
- **Screenshots Archive:** `/Users/saptarshimajumder/Desktop/acmega_website/delivery/screenshots/` (`desktop/` & `mobile/`)

---

## 2. Local Environment Transition (XAMPP Removed)

Per instructions, the legacy XAMPP environment and `/Applications/XAMPP/xamppfiles/htdocs/ACMESGA/` paths are obsolete and excluded.
- **Included Scripts:** `scripts/check-environment.sh`, `scripts/start-local.sh`, `scripts/stop-local.sh`, and `router.php`.
- **Static Local Preview (Verified Ready):** `./scripts/start-local.sh --static` serves `delivery/static/` via Python 3 HTTP server at `http://localhost:8080/` (`http://127.0.0.1:8080/`).
- **Full-Stack PHP Local Server (`php -S` + SQLite):** Ready via `./scripts/start-local.sh` once Homebrew + PHP 8 are installed on macOS (requires user administrator approval; see `LOCAL_DEVELOPMENT_GUIDE.md`).

---

## 3. Summary of Changes & Redesign

1. **ICAEEET-Inspired Dark + Lime-Green Design System (`assets/css/theme.css`):** Deep charcoal/black (`#080A08` / `#101310` / `#171A17`) palette with crisp electric lime-green (`#A3FF00` / `#76D600`), restrained hero glow, responsive typography, sticky header, accessible dropdowns, mobile navigation drawer, and reduced-motion support.
2. **Centralized Configuration (`config/conference.json` + `scripts/sync_data.py`):** Single source of truth driving PHP pages, `assets/js/conference-data.js`, static HTML builds, and downloadable documents (`scripts/generate_downloads.py`).
3. **100% Alignment with Official 2027 Poster & Fee Schedule:**
   - Official title (`3rd INTERNATIONAL CONFERENCE ON` ... `ACMESGA 2027`), dates (`23–24 April 2027`), Hybrid mode, venue, organizing departments, and official email (`acmesga@jiscollege.ac.in`).
   - Verified Track 01–05 exact sequence with real-time keyword search and category filtering.
   - Selectable `Asia/Kolkata` countdown switcher (`31 Jan 2027` Full Paper Submission and `23 Apr 2027` Conference Commencement).
   - Verified official Microsoft CMT URL + decoded QR code (`https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex`).
   - Exact 12-combination registration fee table + interactive calculator matching `conference_registration_fee.docx`.
   - Authentic committee portraits preserved (`Sardar Taranjit Singh`, `Prof. Partha Sarkar`, `Prof. Bidyadhar Subudhi`, `Dr. Moumita Pal`, plus verified external advisors) with clean initials fallbacks where verified photos are unavailable.
   - Updated publisher wording & official `Atlantis Press — Part of Springer Nature` branding (`Advances in Engineering Research`), with legacy CRC Press / Scopus / Web of Science references removed from 2027 pages and archived editions separated cleanly on `archive.php`.
4. **Participants Page (`participants.php`):** Structured guidance adapted cleanly from `icrcicn.in` for authors, academics, industry researchers, research scholars, students, and non-author attendees.
5. **Downloads & Official Poster Modal:** Preserves unaltered `ACMESGA_2027_Official_Poster.pdf`, displays `2700×2700` optimized preview + full-screen zoom modal, and regenerates synchronized brochure, Word, LaTeX, and copyright reference files.
6. **Footer & Security Hardening:** Completely removed `© 2027 JIS College of Engineering. All Rights Reserved.` across every page and build; added discreet centered `Maintained by Saptarshi Majumder` credit with verified LinkedIn link (`https://www.linkedin.com/in/saptarshi-majumder-061b15267`). Hardened `api/`, `admin/`, `.htaccess`, CSRF validation, prepared PDO SQLite/MySQL statements, CSV injection escaping, and environment-based secrets (`.env.example`).

---

## 4. Official Confirmation Still Pending (Awaiting College Authorities)

- Official payment gateway / bank account / UPI / registration form URL & Early Bird cutoff date.
- Keynote and invited speaker announcements.
- Final day-wise technical session schedule (after 15 March 2027).
- Full paper submission cutoff exact hour on `31 January 2027` (currently uses `23:59:59 IST` convention).
- Remaining patron/HOD committee photographs not yet provided (`Dr. Alok Kumar Shrivastav`, `Dr. Karabi Ganguly`, etc.).
