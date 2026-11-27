# ACMESGA 2K27 Conference Website Redesign

[![Live Website](https://img.shields.io/badge/Live_Website-GitHub_Pages-brightgreen?style=for-the-badge&logo=github)](https://saptarshi2005.github.io/acmesga-website/)
[![Local Preview](https://img.shields.io/badge/Local_XAMPP-http%3A%2F%2Flocalhost%2FACMESGA%2F-blue?style=for-the-badge&logo=apache)](http://localhost/ACMESGA/)
[![Target College Domain](https://img.shields.io/badge/Target_Domain-jiscollege.ac.in%2FACMESGA%2F-orange?style=for-the-badge)](https://www.jiscollege.ac.in/ACMESGA/)

> **🌐 Live Website URL:** **[https://saptarshi2005.github.io/acmesga-website/](https://saptarshi2005.github.io/acmesga-website/)**  
> **⚡ Local XAMPP Server:** **[http://localhost/ACMESGA/](http://localhost/ACMESGA/)**  
> **🏛️ Target College URL:** **[https://www.jiscollege.ac.in/ACMESGA/](https://www.jiscollege.ac.in/ACMESGA/)**

---

**Project:** 3rd International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation (ACMESGA 2K27 / ACMEmega 2K27)  
**Host Institution:** JIS College of Engineering (Autonomous), Kalyani, West Bengal, India  
**Branch:** `redesign-2027`  
**Deployment Target:** `https://www.jiscollege.ac.in/ACMESGA/`  
**Publisher:** Atlantis Press (Part of Springer Nature)  

---

## 🏛️ Project Summary & Deliverables

This repository contains the complete redesign and production build for the **2027 International Conference (ACMESGA 2K27)** hosted by **JIS College of Engineering**, prepared for immediate review and hosting by the college web team.

### Delivered Components:
1. **Complete Website Source Code & Production Build:**
   * 10 structured static pages with direct URLs for deep-linking from the official college portal.
   * Modern, lightweight, accessible visual identity tailored to JIS College of Engineering.
   * Fully responsive across desktop, tablet, and mobile devices.
   * Single-source configuration (`assets/js/conference-data.js`) for rapid organizer updates.
2. **Authentic Downloadable Assets:**
   * Official 2027 Conference Brochure (PDF)
   * Manuscript Word Template (`.docx`)
   * LaTeX Manuscript Template Package (`.zip`)
   * Author Copyright & Consent Declaration Form (PDF)
3. **Automated Build & Deployment Engine:**
   * Link audit & asset integrity validator (`scripts/build.py`).
   * Apache `.htaccess` with Gzip, caching, security headers, and 301 legacy URL redirects.
   * Nginx configuration snippet (`nginx.conf`).
   * Portable production zip archive: `ACMESGA_2027_Website_Production_Build.zip`.
4. **Visual Preview Screenshots:**
   * Desktop viewport preview (1440x960): `assets/images/screenshots/desktop-preview.png`
   * Mobile viewport preview (414x896): `assets/images/screenshots/mobile-preview.png`
5. **Comprehensive Handover Documentation:**
   * `docs/AUDIT_REPORT.md`: Comprehensive review of existing site, gap analysis, and 2027 branding confirmation.
   * `docs/DEPLOYMENT_AND_MAINTENANCE_GUIDE.md`: Step-by-step handover guide for JISCE web team.
   * `docs/PORTAL_LISTING_AND_REDIRECTS.md`: Ready-to-paste snippet for JIS official portal + legacy redirect mappings.
   * `docs/PUBLICATION_CHECKLIST.md`: Verified 2027 details vs pending college authorizations.

---

## 📂 Website Structure

```
ACMESGA_Website/
├── index.html                   # Home (Hero, Countdown, Key Dates, Tracks Overview)
├── about.html                   # About Conference, Objectives & JIS College Profile
├── call-for-papers.html         # 5 Research Tracks, Subtopics, Formatting Guidelines
├── dates.html                   # Mobile-friendly Important Dates Timeline & iCal Export
├── submission-registration.html # CMT Instructions, Fee Matrix, Fee Calculator & Bank Details
├── programme.html               # 2-Day Interactive Schedule & Keynote Speaker Profiles
├── committee.html               # Leadership, Conveners, International & National Advisory
├── venue-contact.html           # Kalyani Campus Venue, Directions, Lodging & Contact Form
├── downloads.html               # Brochure, Word (.docx) & LaTeX (.zip) Templates
├── archive.html                 # Retrospective Archive of 2K24 & 2K26 Editions
├── assets/
│   ├── css/
│   │   ├── style.css            # Master Design Tokens & Core Layout
│   │   ├── components.css       # Timelines, Track Cards, Fee Tables, Schedule Tabs
│   │   └── accessibility.css    # WCAG 2.1 AA/AAA Controls, Contrast & Sizing
│   ├── js/
│   │   ├── conference-data.js   # Single Source of Truth for Organizers
│   │   ├── main.js              # Countdown, Drawer, Fee Calculator, Tab Filters
│   │   └── base-path.js         # Subdirectory Base Path Resolver (/ACMESGA/)
│   ├── images/
│   │   ├── logo-jisce.svg       # JIS College of Engineering Crest
│   │   ├── logo-acmesga.svg     # ACMESGA 2K27 Modern Monogram
│   │   ├── campus-illustration.svg # JISCE Kalyani Architectural Campus
│   │   ├── partner-*.svg        # Atlantis Press (Springer Nature), CMT Badges
│   │   └── screenshots/         # Desktop & Mobile High-Resolution Previews
│   └── downloads/               # Authentic PDF, DOCX, and ZIP Templates
├── build/                       # Standalone Production Build
├── docs/                        # Handover Manuals & Checklists
├── scripts/
│   ├── build.py                 # Link Auditor & Zip Packager
│   ├── generate_assets.py       # SVG Vector Generator
│   ├── generate_downloads.py    # PDF/DOCX/ZIP Document Generator
│   └── generate_screenshots.py  # Pillow Screenshot Renderer
└── ACMESGA_2027_Website_Production_Build.zip
```

---

## 🚀 Quick Start & Local Preview

To preview the website locally:
```bash
# Serve via Python's built-in HTTP server
python3 -m http.server 8000
```
Then visit `http://localhost:8000/` in your browser.

To run the automated link audit and recompile the production zip archive:
```bash
python3 scripts/build.py
```

---

## 🏷️ Brand & Naming Reconciliation
* **Official Conference Title:** International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation
* **Established Acronym:** **ACMESGA 2K27**
* **Brief Working Nickname:** *ACMEmega 2K27* (Reconciled as an authorized internal working title and indexed keyword; primary public-facing branding preserves the authentic *ACMESGA* acronym to protect citation index integrity in Scopus/WoS).
