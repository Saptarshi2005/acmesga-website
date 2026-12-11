# ACMESGA 2027 — Final Delivery & Handover Report

**Conference:** 3rd International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation (**ACMESGA 2027**)  
**Organizers:** Departments of ECE, EE & BME, JIS College of Engineering, Kalyani, Nadia, West Bengal, India  
**Date:** 2026-12-11  

---

## 1. Deliverable Paths & Coordinates

- **Primary Workspace:** `/Users/saptarshimajumder/Desktop/acmega_website`
- **GitHub Repository & Branch:** `https://github.com/Saptarshi2005/acmesga-website` · Branch: `redesign-2027-final`
- **Production Deployment ZIP:** `/Users/saptarshimajumder/Desktop/acmega_website/delivery/production/ACMESGA_2027_Website_Final_Production.zip` (`4,053,689` B / `3,959 KB`, `73` entries)
- **Optional Static Fallback ZIP:** `/Users/saptarshimajumder/Desktop/acmega_website/delivery/production/ACMESGA_2027_Static_Preview_Build.zip` (`4,051,488` B / `3,957 KB`, `49` entries)
- **Synchronized Static Preview:** `/Users/saptarshimajumder/Desktop/acmega_website/delivery/static/` (`14` HTML pages)
- **Baseline Pre-Modification Checkpoint:** `/Users/saptarshimajumder/Desktop/acmega_website/backups/acmesga_pre_final_mod_20261211_152924.tar.gz` (`15,128,810` bytes) + baseline archive `backups/acmesga_baseline_20261211_120722.tar.gz`
- **Screenshots:** `/Users/saptarshimajumder/Desktop/acmega_website/delivery/screenshots/` (`desktop/` & `mobile/`)

---

## 2. Final Requested Modifications Completed

1. **Exact 8-Section Committee Hierarchy (`committee.php`, `delivery/static/committee.html`, `index.php`, `config/conference.json`):**
   - Ordered strictly top-to-bottom: `01. Chief Patron` -> `02. Patrons` -> `03. Conference General Chair` -> `04. Conference Programme Chair` -> `05. International Advisory Board` -> `06. National Advisory Board` -> `07. Conference Proceedings Editors` -> `08. Conveners`.
   - Zero members added/removed/altered (`39 / 39` baseline records preserved verbatim; verified in `documentation/COMMITTEE_DATA_VERIFICATION_REPORT.md`).
   - Section `07` displays `"Conference Proceedings Editors will be announced soon."` cleanly without inventing unverified profiles.
   - Section `08` preserves `Dr. Moumita Pal` (Convener, HOD ECE), `Dr. Alok Kumar Shrivastav` (Co-Convener, HOD EE), and `Dr. Karabi Ganguly` (Co-Convener, HOD BME).
2. **Removed Public LaTeX Template & Copyright Transfer Form:**
   - Removed `ACMESGA_2027_LaTeX_Template.zip`, `ACMESGA_2027_Copyright_Transfer_Form.pdf`, `ACMESGA_2027_Paper_Template_Word.docx`, `ACMESGA_2027_Call_For_Papers_Flyer.pdf`, and all associated cards, links, FAQ/guide references, and ZIP artifacts.
3. **Integrated Supplied Springer Nature Manuscript Template (`splnproc2311_mac.docm`):**
   - Original macro-enabled file preserved byte-for-byte at `assets/downloads/splnproc2311_mac.docm` (`105,952` bytes, SHA-256 `5f65f0c2103805bf7344f6c92d8ba64b39de5c32e5b0f965702cd1146f87b2f8`).
   - Added `.docm` `Content-Disposition: attachment` + `X-Content-Type-Options: nosniff` + MIME type rules in `.htaccess`.
   - Added balanced 3-card `.grid-3` Downloads layout (`Official Poster PDF`, `Conference Brochure PDF`, `Springer Nature Manuscript Template` with `.docm` label and lime-green `Download Manuscript Template` CTA).
   - Preserved `Atlantis Press, part of Springer Nature` (`Advances in Engineering Research`) publication statement without LNCS claims.
4. **Integrated Official Call for Reviewers Google Form (`https://forms.gle/6rHZQkwgzc9CTjSF8`):**
   - Integrated `Apply as a Reviewer ↗` (`target="_blank" rel="noopener noreferrer"`) across homepage `#reviewers`, `committee.php`/`committee.html`, `submit.php`/`submit.html`, `includes/footer.php`, and the regenerated brochure PDF while preserving `acmesga@jiscollege.ac.in` and keeping Microsoft CMT separate.
5. **Footer Compliance Maintained:**
   - Verified zero instances of `© 2027 JIS College of Engineering. All Rights Reserved.` and retained discreet `Maintained by Saptarshi Majumder` + LinkedIn profile link (`https://www.linkedin.com/in/saptarshi-majumder-061b15267`).

---

## 3. Items Flagged for Institutional Confirmation Before Public Launch
- Confirm public/anonymous vs Google sign-in requirement on `Reviewer Application form (ACMESGA2K27)` (`https://forms.gle/6rHZQkwgzc9CTjSF8`).
- Confirm `splnproc2311_mac.docm` suitability for *Advances in Engineering Research* (file internally carries LNCS sample text).
- Supply official `07. Conference Proceedings Editors`, keynote speakers, final session schedule, registration payment/bank details, Early Bird cutoff date, and remaining unverified committee portraits.
