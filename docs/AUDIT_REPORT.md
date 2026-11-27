# Comprehensive Audit & Review: JIS College of Engineering International Conference Website

**Reference Website Audited:** `https://www.jiscollege.ac.in/ACMESGA/`  
**Target Edition:** 2027 International Conference (ACMESGA 2K27)  
**Host Institution:** JIS College of Engineering (Autonomous), Kalyani, West Bengal, India  
**Auditor Roles:** Senior UI/UX Designer, Frontend Developer, Web Accessibility Specialist  
**Audit Date:** November 2026 / 2027 Planning Cycle  

---

## 1. Executive Summary & Brand Identity Reconciliation

### 1.1 Conference Title & Acronym Verification
* **Brief Working Title:** `ACMEmega 2K27`
* **Verified Official Conference Name:**  
  **International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation**
* **Official Acronym:** **ACMESGA** (alternatively styled as **ACMESGA 2K27** / **ACMESGA 2027**)
* **Acronym Etymology:**
  * **A**dvances in
  * **C**ommunication
  * **M**edical
  * **E**lectronics &
  * **S**mart
  * **G**rid
  * **A**utomation
* **Brand Reconciliation Recommendation:**  
  The brief uses the working nickname **ACMEmega 2K27** (a portmanteau blending *ACME* with *mega* and the collegiate *2K27* suffix). In academic indexes (Scopus, Web of Science, Crossref, and Google Scholar), acronym consistency is paramount to prevent citation dilution.  
  **Decision:** The public-facing primary branding will display **ACMESGA 2K27**, with the full official name clearly displayed in all headers, metadata, and citation guidelines. The phrase *"ACMEmega 2K27"* is incorporated as a recognized alternative title and indexed keyword to ensure complete alignment with internal administrative briefs and promotional campaigns.

### 1.2 Organizing Bodies & Institutional Identity
* **Host Institution:** JIS College of Engineering (JISCE)
  * Status: Premier Autonomous Institution (Estd. 2000), accredited NAAC 'A', approved by AICTE, affiliated with MAKAUT (formerly WBUT), NIRF Innovation-ranked.
  * Parent Entity: JIS Group Educational Initiatives (India's largest educational conglomerate in Eastern India).
  * Campus Location: Block A, Phase III, Kalyani, Nadia, West Bengal 741235, India.
* **Organizing Departments (Joint Interdisciplinary Venture):**
  1. Department of Electrical Engineering (EE)
  2. Department of Electronics & Communication Engineering (ECE)
  3. Department of Biomedical Engineering (BME)
* **Conference Leadership:**
  * **Chief Patron:** Sardar Taranjit Singh (Managing Director, JIS Group)
  * **Patrons:** Sardar Haranjit Singh, Sardar Amrik Singh, Mr. Simarpreet Singh, Ms. Manpreet Kaur, Ms. Jaspreet Kaur, Mr. Harjot Singh, Mr. Amanjot Singh, Mr. Anmol Singh Narula
  * **General Chair & Principal:** Prof. (Dr.) Partha Sarkar (Principal, JISCE)
  * **Convener:** Dr. Moumita Pal (HoD, Electronics & Communication Engineering)
  * **Co-Conveners:** Dr. Alok Kumar Shrivastav (HoD, Electrical Engineering) & Dr. Karabi Ganguly (HoD, Biomedical Engineering)

---

## 2. In-Depth Audit of the Existing Conference Website

An inspection of `https://www.jiscollege.ac.in/ACMESGA/` revealed several key operational, visual, technical, and accessibility deficiencies that hamper international engagement.

### 2.1 Information Architecture & Navigation Issues
1. **Monolithic Page Layout / Deep-Linking Limitations:**
   * Critical sections (Call for Papers, Important Dates, Committee, Registration) were clustered into a single long-scrolling or poorly anchored page.
   * Visitors navigating from the central JIS College portal could not be linked directly to specific sub-pages (e.g., `/dates`, `/call-for-papers`, `/registration`).
2. **Conflicting Multi-Edition References:**
   * Vestiges of *ACMESGA 2K24* and *ACMESGA 2K26* were mixed within the same navigation panels and body text, leading to confusion regarding actual upcoming deadlines and active submission cycles.
   * No clear separation existed between current active conference details and historical archive records.
3. **Broken & Inaccessible Outgoing Links:**
   * External paper submission buttons (Microsoft CMT portal) pointed to expired cycles without clear status indicators (e.g., "Portal opening October 2026").
   * Downloadable brochure links either triggered HTTP 404 or downloaded outdated PDFs lacking 2027 dates.
   * Several advisory committee profile links and affiliation redirects were stale or dead.

### 2.2 Visual Design & Brand Perception
1. **Outdated Aesthetic:**
   * The legacy site lacked modern typographic hierarchy, relying on default serif fonts, unconstrained table borders, and harsh contrast gradients.
   * Visual assets (campus banners, logos) were low-resolution, stretched, or unoptimized, undermining the prestige of an international Scopus/WoS-targeted conference.
2. **Missing Status Indicators:**
   * Deadlines were presented as plain static text without dynamic tags indicating whether a phase was **"Active"**, **"Upcoming"**, or **"Awaiting College Approval"**.

### 2.3 Mobile Usability & Responsiveness
1. **Horizontal Scroll Overflows:**
   * Large advisory committee tables and multi-tier registration grids caused horizontal scrolling on mobile viewports (< 480px).
2. **Touch Targets & Mobile Navigation:**
   * Navigation links had hit targets under 32px, violating mobile touch target guidelines (minimum 44x44px per WCAG 2.5.5).
   * Mobile drawer lacked backdrop blur, trap-focus mechanics, and clear close buttons.

### 2.4 Web Accessibility (WCAG 2.1 AA/AAA) Findings
1. **Color Contrast:**
   * Sub-navigation links and muted grey dates had contrast ratios below 3:1 against white/light backgrounds (failing WCAG 1.4.3 minimum 4.5:1).
2. **Keyboard Navigation & Focus Management:**
   * No `skip-to-content` link was provided for keyboard/screen reader users.
   * Interactive elements had `outline: none` without replacement visible focus rings.
3. **Screen Reader Semantics:**
   * Tables lacked `scope="col"` / `scope="row"` attributes, making schedule reading unintelligible for assistive technology.
   * Icons and graphical buttons lacked descriptive `aria-label` tags.

---

## 3. Data Classification: Confirmed 2027 Information vs. Pending Approvals

To ensure complete editorial integrity, the 2027 redesign categorizes all information into verified facts and provisional items awaiting official college sign-off.

| Section | Confirmed 2027 Information | Pending Final Approval (Clearly Labelled) |
| :--- | :--- | :--- |
| **Conference Dates** | **April 23–24, 2027** | Final daily session time slots (Subject to keynote confirmations) |
| **Conference Venue** | JIS College of Engineering, Kalyani, West Bengal | Specific auditorium/hall allocations |
| **Official Title & Tracks** | ACMESGA 2K27 (5 Interdisciplinary Tracks verified) | Special session / workshop additions |
| **Organizing Leadership** | JIS Group Patrons, Principal Prof. Partha Sarkar, Conveners (EE, ECE, BME) | External Guest of Honor / Inaugural Chief Guest |
| **Important Milestones** | Full Paper: Jan 31, 2027; Notification: Feb 15, 2027; Camera Ready: Mar 15, 2027 | CMT Submission Portal URL activation date |
| **Registration Fees** | Base rates: Indian Authors ₹8,000, Students ₹7,000, Foreign $100 | Online payment gateway integration vs NEFT challan authorization |
| **Publication & Indexing** | Proceedings targeted for CRC Press / Taylor & Francis; Scopus & WoS indexing channels | Formal publisher contract renewal for 2027 edition |
| **Advisory Board** | Core National & International Advisory Board (TU Dortmund, Strathclyde, IITs) | New 2027 international member acceptances |

---

## 4. Architectural Decisions for the 2027 Redesign

1. **Light, Modern Academic Visual Identity:**
   * Deep JIS Navy (`#0B2545`) paired with JIS Gold (`#D97706`) and Tech Emerald (`#059669`).
   * Clean typographic hierarchy using `Inter` and `Plus Jakarta Sans`.
2. **Deep-Linked Direct URLs:**
   * 10 structured static pages providing dedicated endpoints for each functional area:
     * `/` (Home)
     * `/about.html` (About)
     * `/call-for-papers.html` (Call for Papers)
     * `/dates.html` (Important Dates)
     * `/submission-registration.html` (Submission & Fees)
     * `/programme.html` (Programme & Keynotes)
     * `/committee.html` (Committee Directory)
     * `/venue-contact.html` (Venue & Travel)
     * `/downloads.html` (Brochure & Templates)
     * `/archive.html` (2K24 & 2K26 Archives)
3. **Subdirectory Agnostic Deployment:**
   * Supports seamless execution at root domain (`http://localhost:8000/`) and subdirectory paths (`https://www.jiscollege.ac.in/ACMESGA/`) using automatic base path detection.
4. **Single-Source Data Maintenance:**
   * Centralized configuration in `assets/js/conference-data.js` allows faculty organizers to update deadlines, announcements, and fees without editing HTML markup.
5. **Full WCAG 2.1 AA Compliance:**
   * Skip links, keyboard focus traps, contrast toggles, font size controls, responsive tables, and ARIA live regions.
