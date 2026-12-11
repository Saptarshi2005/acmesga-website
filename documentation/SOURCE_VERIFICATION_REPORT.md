# ACMESGA 2027 — Source-of-Truth Verification Report

This report documents every factual item, template asset, committee hierarchy change, and external integration verified against the authorized source hierarchy.

---

## 1. Authoritative Sources Audited
1. **Final Modifications Prompt & Previous Master Prompt (2026-12-11):** Explicit 8-tier committee hierarchy (`01`–`08`), strict committee data preservation (`0` imported external committee facts), removal of obsolete LaTeX and Copyright Transfer Form downloads, integration of `splnproc2311_mac.docm` and `https://forms.gle/6rHZQkwgzc9CTjSF8`, XAMPP removal (`acmega_website` workspace), and footer maintenance credit rules.
2. **Official Poster (`source_materials/ACMESGA_2027_Official_poster.pdf`):** Event title (`3rd INTERNATIONAL CONFERENCE ON Advances in Communication, Medical Electronics and Smart Grid Automation`), dates (`23–24 April 2027`), Hybrid mode, venue, organizing departments (`ECE, EE and BME`), Track `01`–`05` exact sequence, 4 milestone dates, Atlantis Press (*Advances in Engineering Research*) publication statement, `acmesga@jiscollege.ac.in`, official logos, and Microsoft CMT submission QR code.
3. **Supplied Springer Nature Manuscript Template (`source_materials/splnproc2311_mac.docm`):**
   - **Original Filename Preserved:** `splnproc2311_mac.docm` (`105,952` bytes, Microsoft Word Macro-enabled Document `.docm`).
   - **Verified SHA-256 Checksum:** `5f65f0c2103805bf7344f6c92d8ba64b39de5c32e5b0f965702cd1146f87b2f8` (matched verbatim in workspace `assets/downloads/splnproc2311_mac.docm` and inside `ACMESGA_2027_Website_Final_Production.zip`).
   - **Safe Inspection Result:** OOXML structure checked via Python `zipfile` + `xml.etree` without macro execution; contains standard Springer `customUI14.xml` styling toolbar + `word/vbaProject.bin` + sample sample text (`lncs@springer.com`). Local `clamscan` was not installed on this Mac (available system AV CLI check N/A; document preserved byte-for-byte).
   - **Publisher-Format Confirmation Flag:** Notice `splnproc2311_mac.docm` carries internal Springer LNCS sample formatting headers (`lncs@springer.com`), whereas the approved poster specifies publication consideration in **Atlantis Press, part of Springer Nature (*Advances in Engineering Research*)**. Per §14.6 instructions, LNCS publication claims were **not** added to the website; official confirmation of camera-ready template applicability for *Advances in Engineering Research* is flagged before public release.
4. **Registration Fee Schedule (`source_materials/conference_registration_fee.docx`):** All 12 combinations unchanged across Industry (Author), Academics (Author), and Non-Author or Attendee × India (INR) / Other Countries (USD) × Early Bird / Late.
5. **Existing Verified Website & Repository (`836b6ca`, `9f314d0`, `documentation/committee_baseline_snapshot.json`):** Preserved all 39 committee entries verbatim and LinkedIn profile URL `https://www.linkedin.com/in/saptarshi-majumder-061b15267`.

---

## 2. Reviewer Google Form External Verification
- **Configured URL:** `https://forms.gle/6rHZQkwgzc9CTjSF8`
- **Resolved Destination:** `https://docs.google.com/forms/d/e/1FAIpQLSc11DsSOy6LYbzbpFHtW_3acU5dM1QDqAsGqLZ61o0WbJynGw/viewform` (`HTTP 200 OK`)
- **Form Title Observed:** `Reviewer Application form (ACMESGA2K27)`
- **Observed Access Restriction (§15.5 Finding):** The form opens, **but presents a `"Sign in to continue — To fill out this form, you must be signed in."` modal** to anonymous/signed-out visitors (standard when Google account verification/limit-to-1-response/file-upload is enabled in Google Forms settings). Organizers should confirm whether sign-in requirement is intentional for reviewers.

---

## 3. Items Explicitly Flagged as Awaiting Institutional Confirmation
1. **07. Conference Proceedings Editors:** Empty in baseline repository; displays institutional announcement notice (`"Conference Proceedings Editors will be announced soon."`).
2. **Publisher Template Format Confirmation:** Confirm whether `splnproc2311_mac.docm` applies verbatim for final camera-ready *Advances in Engineering Research* submissions or will be supplemented after acceptance (15 Feb 2027).
3. **Google Form Anonymous Access Setting:** Confirm whether `Reviewer Application form (ACMESGA2K27)` should require Google sign-in.
4. **Early Bird Cutoff Date, Payment Gateway / Bank / UPI / Refund Policy:** Marked as awaiting confirmation.
5. **Keynote & Invited Speakers and Detailed Session Schedule:** Marked as awaiting announcement.
6. **Exact Submission Cutoff Hour (31 Jan 2027):** Displays `23:59:59 IST` convention with disclaimer note.
7. **Unverified Committee Portraits:** Initials avatars retained until verified portraits are provided.
