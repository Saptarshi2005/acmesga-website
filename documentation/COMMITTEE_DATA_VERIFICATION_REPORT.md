# ACMESGA 2027 — Before-and-After Committee Data Verification Report

**Audit Date:** 2026-12-11  
**Baseline Snapshot:** [`documentation/committee_baseline_snapshot.json`](committee_baseline_snapshot.json)  
**Updated Configuration:** [`config/conference.json`](../config/conference.json)  
**Rendered Templates Verified:** `committee.php` and `delivery/static/committee.html`  

---

## 1. Source-of-Truth Statement
- Committee hierarchy (`01` through `08`) follows the explicit specification in the final project prompt.
- Zero names, designations, affiliations, biographies, or photographs were imported from ICAEEET 2027, ICRCICN, external conferences, unverified search results, or screenshot artifacts.
- All 39 existing approved ACMESGA 2027 committee records present in the baseline snapshot were preserved verbatim.

---

## 2. Before-and-After Section Mapping & Member Counts

| Section Hierarchy (After) | Baseline Source Key (Before) | Count Before | Count After | Layout Implemented |
| :--- | :--- | :---: | :---: | :--- |
| **01. Chief Patron** | `leadership[0]` | 1 | 1 | Prominent centered solo profile card |
| **02. Patrons** | `patrons` | 8 | 8 | Responsive grid (4 cols desktop / 2 tablet / 1 mobile) |
| **03. Conference General Chair** | `leadership[1]` | 1 | 1 | Centered solo profile card |
| **04. Conference Programme Chair** | `leadership[2]` | 1 | 1 | Centered solo profile card |
| **05. International Advisory Board** | `internationalAdvisory` | 9 | 9 | Compact 3-column grid (2 tablet / 1 mobile) |
| **06. National Advisory Board** *(Academia + Industry)* | `nationalAdvisoryAcademic` (10) + `nationalAdvisoryIndustry` (6) | 16 | 16 | Retaining existing Academic (10) & Industry (6) subdivisions |
| **07. Conference Proceedings Editors** | *(None in baseline repo)* | 0 | 0 | Dedicated Section 07 status notice: *"Conference Proceedings Editors will be announced soon."* (no fabricated bios) |
| **08. Conveners** | `conveners` | 3 | 3 | Prominent Convener card (`Dr. Moumita Pal`) + balanced Co-Conveners (`Dr. Alok Kumar Shrivastav`, `Dr. Karabi Ganguly`) |
| **TOTAL UNIQUE COMMITTEE ENTRIES** | — | **39** | **39** | **100% Preserved** |

---

## 3. Programmatic Diff Comparison Results

Executed Python field-by-field comparison between `documentation/committee_baseline_snapshot.json` and `config/conference.json["committee"]`:

- **Total Unique Entries Before:** `39`
- **Total Unique Entries After:** `39`
- **Unauthorized Additions:** `0` (`[]`)
- **Unauthorized Removals:** `0` (`[]`)
- **Unauthorized Name / Spelling Changes:** `0` (`[]`)
- **Unauthorized Role Changes:** `0` (`[]`)
- **Unauthorized Designation Changes:** `0` (`[]`)
- **Unauthorized Affiliation Changes:** `0` (`[]`)
- **Unauthorized Biography / Expertise Changes:** `0` (`[]`)
- **Unauthorized Photograph Replacements:** `0` (`[]`)
- **Additional Non-Hierarchy Sections Between 01–08:** `0` *(Call for Reviewers banner sits separately after Section 08 in its own post-committee band.)*

---

## 4. Verified Leadership & Conveners Roster Summary

| Tier | Member | Role | Designation & Institutional Affiliation | Photo Status |
| :--- | :--- | :--- | :--- | :--- |
| 01 | Sardar Taranjit Singh | Chief Patron | Managing Director, JIS Group Educational Initiatives · JIS Group, Kolkata, India | `assets/images/committee/taranjit_singh.jpg` |
| 03 | Prof. (Dr.) Partha Sarkar | General Chair & Principal | Principal, JIS College of Engineering (Autonomous) · JIS College of Engineering, Kalyani, West Bengal | `assets/images/committee/partha_sarkar.jpg` |
| 04 | Prof. (Dr.) Bidyadhar Subudhi | Programme Chair | Director, National Institute of Technology (NIT) Warangal · Fellow INAE, Fellow IET (UK) | `assets/images/committee/bidyadhar_subudhi.jpg` |
| 08 | Dr. Moumita Pal | Convener | Associate Professor & HOD, Dept. of Electronics & Communication Engg. · JIS College of Engineering, Kalyani (`head_ece@jisgroup.org`) | `assets/images/committee/moumita_pal.jpg` |
| 08 | Dr. Alok Kumar Shrivastav | Co-Convener | Associate Professor & HOD, Dept. of Electrical Engineering · JIS College of Engineering, Kalyani (`head_ee@jiscollege.ac.in`) | Initials avatar (`AK` — awaiting verified photo) |
| 08 | Dr. Karabi Ganguly | Co-Convener | Associate Professor & HOD, Dept. of Biomedical Engineering · JIS College of Engineering, Kalyani (`head_bme@jisgroup.org`) | Initials avatar (`KG` — awaiting verified photo) |

---

## 5. Missing Official Information Flagged (Never Fabricated)
1. **07. Conference Proceedings Editors:** Neither `config/conference.json` nor Git history (`836b6ca`) contains confirmed Proceedings Editors for ACMESGA 2027. Section 07 is positioned cleanly in exact rank order and displays an institutional announcement notice pending secretariat confirmation.
2. **Remaining Committee Portraits:** Patrons without individually verified photos (8), Co-Conveners (`Dr. Alok Kumar Shrivastav`, `Dr. Karabi Ganguly`), International Advisory (3), Academic Advisory (2), and Industry Advisory (5) use clean dark-theme initials avatars rather than unverified or AI-generated portraits.
