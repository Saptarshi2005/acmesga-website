# ACMESGA 2027 (ACMEmega 2027) - Master Brochure Source Package

**Conference:** 3rd International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation (ACMESGA 2027 / ACMEmega 2027)  
**Host Institution:** JIS College of Engineering (Autonomous), Kalyani, West Bengal, India  
**Document Format:** 4-Page A4 Portrait Brochure (210mm × 297mm)  
**Purpose:** Executive presentation to the Principal of JIS College of Engineering for administrative approval, followed by print production and digital distribution.

---

## 📂 Source Package Contents

```
brochure_source/
├── generate_brochures.py      # Master Python compiler generating all 3 PDF editions
├── brochure.html              # Editable HTML5 print template for browser preview & printing
├── brochure.css               # A4-calibrated print styling and design tokens
├── README.md                  # Editing manual, asset sources, and compilation guide
└── assets/                    # Linked high-resolution verified branding and media assets
    ├── logo-jisce-seal.png    # Official JIS College of Engineering circular seal (transparent)
    ├── logo-jis-group.png     # Official JIS Group Educational Initiatives emblem
    ├── campus-official.jpg    # Authentic high-resolution photograph of JISCE Kalyani campus
    ├── partner-crc.png        # CRC Press / Taylor & Francis Group logo
    ├── partner-scopus.jpg     # Elsevier Scopus indexing logo
    ├── partner-wos.png        # Clarivate Web of Science logo
    └── qr-code.svg            # Verified vector QR code linking to conference portal
```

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
