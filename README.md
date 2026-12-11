# ACMESGA 2027 — Official Conference Website

**3<sup>rd</sup> International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation**  
Organized by the **Departments of Electronics and Communication Engineering (ECE), Electrical Engineering (EE), and Biomedical Engineering (BME)**, **JIS College of Engineering (Autonomous), Kalyani, Nadia, West Bengal, India**.

- **Conference Dates:** 23–24 April 2027
- **Mode:** Hybrid — Physical (Kalyani Campus) & Virtual
- **Official Email:** `acmesga@jiscollege.ac.in`
- **Publication:** Atlantis Press, part of Springer Nature (*Advances in Engineering Research*)
- **Repository:** `https://github.com/Saptarshi2005/acmesga-website` (development branch: `redesign-2027-final`)

---

## Project Architecture & Directory Layout

```text
acmega_website/
├── index.php, about.php, call-for-papers.php, dates.php, submit.php,
│   register.php, participants.php, committee.php, speakers.php,
│   programme.php, downloads.php, venue-contact.php, archive.php,
│   submission-status.php            # Full-stack PHP application pages
├── admin/                           # Secretariat admin console (CSRF + PDO + session auth)
├── api/                             # Server-side endpoints (contact inquiry & redirects)
├── assets/
│   ├── css/theme.css                # Dark & lime-green ICAEEET-inspired design system
│   ├── js/conference-data.js        # Auto-synced JS store from config/conference.json
│   ├── js/main.js                   # Countdown, tracks search/filter, 12-case fee calc, FAQ, modal
│   ├── logos/                       # Verified institutional & publisher marks from poster
│   ├── images/                      # Official poster preview, verified CMT QR, campus & committee portraits
│   └── downloads/                   # Official Poster PDF, updated Brochure PDF, Springer Nature template (.docm)
├── config/
│   ├── conference.json              # Single source of truth (dates, tracks 1-5, fees x12, committee)
│   └── config.php                   # Env-driven config, CSRF, rate limit, sanitization, base path
├── includes/
│   ├── header.php, footer.php       # Reusable navigation & footer (no JISCE copyright; discreet credit)
│   ├── components.php               # Shared section renderers
│   └── db.php                       # SQLite 3 (default) + optional MySQL PDO connector
├── database/schema.sql              # Relational schema for MySQL / SQLite
├── scripts/
│   ├── check-environment.sh         # macOS toolchain & port diagnostics (no XAMPP)
│   ├── start-local.sh               # Local PHP built-in server or static fallback preview
│   ├── stop-local.sh                # Safe PID-scoped local server shutdown
│   ├── sync_data.py                 # Syncs config/conference.json -> assets/js/conference-data.js
│   ├── generate_downloads.py        # Generates synchronized 2027 brochure & templates
│   └── build.py                     # Compiles delivery/static/ and delivery/production/*.zip
├── tests/run_qa_checks.py           # Automated verification suite
├── documentation/                   # Backup, verification, test, and handover reports
├── source_materials/                # Preserved original uploaded poster, fee DOCX, screenshots (gitignored)
├── backups/                         # Timestamped baseline recovery archives (gitignored)
└── delivery/
    ├── production/                  # Clean ACMESGA_2027_Website_Final_Production.zip
    ├── static/                      # Synchronized static HTML preview build
    ├── screenshots/                 # Desktop & mobile verification captures
    └── reports/                     # Final test & verification outputs
```

## Quick Start (macOS Without XAMPP)

See [LOCAL_DEVELOPMENT_GUIDE.md](LOCAL_DEVELOPMENT_GUIDE.md) for full startup, PHP installation instructions, and static preview fallback.
