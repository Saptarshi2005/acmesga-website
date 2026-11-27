# ACMESGA 2027 (ACMEmega 2027) - Master Brochure Source Package

**Conference:** 3rd International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation (ACMESGA 2027 / ACMEmega 2027)  
**Host Institution:** JIS College of Engineering (Autonomous), Kalyani, West Bengal, India  
**Document Format:** 6-Page A4 Portrait Brochure (210mm × 297mm)  
**Purpose:** Executive presentation to the Principal of JIS College of Engineering for administrative approval, followed by print production and digital distribution.

---

## 📂 Source Package Contents

```
brochure_source/
├── generate_brochures.py      # Master Python compiler generating all 3 PDF editions (6-Page Deluxe Edition)
├── brochure.html              # Editable HTML5 print template for browser preview & printing
├── brochure.css               # A4-calibrated print styling and design tokens
├── README.md                  # Editing manual, asset sources, and compilation guide
├── renders/                   # High-resolution raster page proofs (PNG) for visual inspection
└── assets/                    # Linked high-resolution verified branding and media assets
    ├── logo-jisce-seal.png    # Official JIS College of Engineering circular seal (transparent)
    ├── logo-jis-group.png     # Official JIS Group Educational Initiatives emblem
    ├── campus-official.jpg    # Authentic high-resolution photograph of JISCE Kalyani campus
    ├── partner-atlantis.png   # Official Atlantis Press (Part of Springer Nature) lockup (300 DPI)
    ├── partner-atlantis.svg   # Official Atlantis Press (Part of Springer Nature) vector emblem
    ├── qr-code.svg            # Verified vector QR code linking to conference portal
    └── committee/             # High-resolution (300 DPI) verified portraits & neutral placeholders
        ├── taranjit_singh.jpg # Sardar Taranjit Singh (Managing Director, JIS Group / Chancellor, JISU)
        ├── partha_sarkar.jpg  # Prof. (Dr.) Partha Sarkar (Principal & General Chair, JISCE)
        ├── bidyadhar_subudhi.jpg # Prof. (Dr.) Bidyadhar Subudhi (Director, NIT Warangal / Programme Chair)
        ├── christian_rehtanz.jpg # Prof. (Dr.) Christian Rehtanz (TU Dortmund University, Germany)
        ├── david_infield.jpg  # Prof. (Dr.) David Infield (University of Strathclyde, UK)
        ├── gabriele_grandi.jpg # Prof. (Dr.) Gabriele Grandi (University of Bologna, Italy)
        ├── stig_munk_nielsen.jpg # Prof. (Dr.) Stig Munk-Nielsen (Aalborg University, Denmark)
        ├── wang_lipo.jpg      # Prof. (Dr.) Wang Lipo (Nanyang Technological University, Singapore)
        ├── barbara_montanari.jpg # Prof. (Dr.) Barbara Montanari (STFC Daresbury Laboratory, UK)
        ├── partha_sarathi_mallick.jpg # Prof. (Dr.) Partha S. Mallick (Pro-VC, VIT Vellore)
        ├── pk_sadhu.jpg       # Prof. (Dr.) P. K. Sadhu (Senior Professor, IIT ISM Dhanbad)
        ├── soumya_ranjan_mohanty.jpg # Prof. (Dr.) Soumya R. Mohanty (Professor, IIT BHU Varanasi)
        ├── kailash_chandra_ray.jpg # Prof. (Dr.) Kailash C. Ray (Professor, IIT Patna)
        ├── angsuman_sarkar.jpg # Prof. (Dr.) Angsuman Sarkar (Professor, KGEC Kalyani)
        ├── debobrata_nayak.jpg # Dr. Debobrata Nayak (Director Cyber Security, PwC India)
        ├── moumita_pal.jpg    # Dr. Moumita Pal (HoD ECE, JISCE / Convener)
        ├── alok_kumar_shrivastav.jpg # Dr. Alok Kumar Shrivastav (HoD EE, JISCE / Co-Convener)
        └── ...                # Neutral SVG/PNG placeholders for remaining advisory members
```

> **Editorial Policy Note:** In accordance with institutional guidelines, all references, logos, badges, and indexing claims for CRC Press, Scopus, and Web of Science have been strictly removed. The official proceedings publisher is **Atlantis Press (Part of Springer Nature)**.

---

## 🚀 How to Compile & Export the PDFs

To recompile all three PDF editions, execute the master Python script from the project root:

```bash
python3 brochure_source/generate_brochures.py
```

### Generated Deliverables:
1. **`ACMESGA_2027_Brochure_Review_Draft.pdf`**:
   * Features a discreet gold review banner: `DRAFT FOR PRINCIPAL'S APPROVAL • JISCE ACADEMIC COUNCIL REVIEW`.
   * Includes provisional tags (`[To be confirmed]`) on items awaiting formal administrative sign-off (e.g. CMT activation, payment gateway audit, formal publisher MoU).
2. **`ACMESGA_2027_Brochure_Print_Ready.pdf`**:
   * Full A4 portrait plus 3mm bleed margin (612.3 pt × 858.9 pt).
   * Professional corner crop marks.
   * Embedded fonts and high-resolution (300+ DPI) photography and crests.
   * Watermarks removed for clean commercial offset or digital printing.
3. **`ACMESGA_2027_Brochure_Digital.pdf`**:
   * Standard A4 portrait (595.3 pt × 841.9 pt).
   * Fully clickable hyperlinks on conference URLs, Microsoft CMT links, and email addresses.
   * High-contrast scannable QR code linking to `https://www.jiscollege.ac.in/ACMESGA/`.
   * Optimized file size for sharing via Email, WhatsApp, and the college portal.

---

## ✏️ How to Edit the Content

### Option A: Using Python (`generate_brochures.py`)
1. Open `brochure_source/generate_brochures.py` in your code editor.
2. Edit milestone dates in the `milestones` array (Page 3).
3. Edit tariff figures in the `tariffs` array (Page 3).
4. Update advisory committee members or keynote speakers in the `lead_left` / `lead_right` blocks (Page 4).
5. Run `python3 brochure_source/generate_brochures.py` to regenerate the PDFs.

### Option B: Using HTML/CSS (`brochure.html`)
1. Open `brochure_source/brochure.html` in Google Chrome, Microsoft Edge, or Safari.
2. Edit the HTML text directly for any section.
3. Press `Ctrl + P` (or `Cmd + P` on macOS).
4. In the print dialog:
   * **Destination:** Save as PDF
   * **Paper Size:** A4
   * **Margins:** None
   * **Options:** Enable "Background graphics"
5. Click **Save** to export your updated PDF.

---

## 🏛️ Verified Institutional Assets & Source Reference

* **Official College Seal:** Extracted from verified institutional records (`https://www.jiscollege.ac.in/ACMESGA/images/logos/college-logo.png` and `pdf/admission2k25.pdf`).
* **Campus Photography:** Authentic photograph of the JIS College of Engineering Kalyani campus extracted from the official `PROSPECTUS 2025-2026.pdf`.
* **Conference Web Portal:** `https://www.jiscollege.ac.in/ACMESGA/`
