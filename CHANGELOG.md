# Changelog — ACMESGA 2027 Website

## [2027-Final-Refinement] - 2026-12-11 (2nd Pass)
### Changed
- **Committee Hierarchy (`committee.php`, `delivery/static/committee.html`, `config/conference.json`, `assets/css/theme.css`):** Reorganized into exact 8-tier top-to-bottom sequence (`01. Chief Patron`, `02. Patrons`, `03. Conference General Chair`, `04. Conference Programme Chair`, `05. International Advisory Board`, `06. National Advisory Board`, `07. Conference Proceedings Editors`, `08. Conveners`) while preserving all `39 / 39` verified committee members verbatim (`0` additions/removals/field diffs).
- **Manuscript Template Integration (`assets/downloads/splnproc2311_mac.docm`, `.htaccess`, `downloads.php`, `submit.php`, `index.php`):** Integrated exact supplied Springer Nature Word macro-enabled template (`105,952` B, SHA-256 `5f65f0c2103805bf7344f6c92d8ba64b39de5c32e5b0f965702cd1146f87b2f8`), added Apache `.docm` attachment & `nosniff` headers, and balanced the Downloads grid (`grid-3`).
- **Call for Reviewers (`index.php`, `committee.php`, `submit.php`, `includes/footer.php`):** Integrated supplied Reviewer Expression of Interest Google Form (`https://forms.gle/6rHZQkwgzc9CTjSF8`) with `"Apply as a Reviewer ↗"` buttons alongside `acmesga@jiscollege.ac.in`.
- **Documentation & Verification:** Added `documentation/COMMITTEE_DATA_VERIFICATION_REPORT.md` with baseline diff audit, updated `TEST_REPORT.md` (`1212 / 1212` QA pass), `SOURCE_VERIFICATION_REPORT.md`, and `FINAL_DELIVERY_REPORT.md`.

### Removed
- Permanently removed obsolete public LaTeX template (`ACMESGA_2027_LaTeX_Template.zip`), public Copyright Transfer Form (`ACMESGA_2027_Copyright_Transfer_Form.pdf`), generic Word template (`ACMESGA_2027_Paper_Template_Word.docx`), duplicate flyer (`ACMESGA_2027_Call_For_Papers_Flyer.pdf`), and all associated public references.

---

## [2027-Redesign-Baseline] - 2026-12-11
### Added & Updated
- Recovered repository from `https://github.com/Saptarshi2005/acmesga-website` (`836b6ca`) into `/Users/saptarshimajumder/Desktop/acmega_website` on branch `redesign-2027-final`.
- Replaced obsolete XAMPP scripts with macOS-compatible `check-environment.sh`, `start-local.sh`, `stop-local.sh`, and `router.php`.
- Redesigned full UI/UX in ICAEEET 2027 dark + lime-green theme (`#080A08` / `#A3FF00`) with `participants.php`, countdown switcher, track search/filter, 12-combo registration fee calculator, official poster lightbox, Atlantis Press branding, Microsoft CMT QR verification, and maintainer credit (`Maintained by Saptarshi Majumder` + LinkedIn).
