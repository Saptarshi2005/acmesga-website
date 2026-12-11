#!/usr/bin/env python3
"""
ACMESGA 2027 - Synchronized Official Downloads Generator
Reads directly from config/conference.json to ensure 100% alignment across:
1. ACMESGA_2027_Call_For_Papers_Brochure.pdf
2. ACMESGA_2027_Paper_Template_Word.docx
3. ACMESGA_2027_LaTeX_Template.zip
4. ACMESGA_2027_Copyright_Transfer_Form.pdf
Note: Preserves source_materials/ACMESGA_2027_Official_poster.pdf unaltered as ACMESGA_2027_Official_Poster.pdf.
"""
import json
import os
import shutil
import zipfile
from reportlab.lib.pagesizes import letter
from reportlab.lib import colors
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle, Image as RLImage
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
import docx
from docx.shared import Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
CONF_PATH = os.path.join(ROOT, "config", "conference.json")
DL_DIR = os.path.join(ROOT, "assets", "downloads")
os.makedirs(DL_DIR, exist_ok=True)

with open(CONF_PATH, "r", encoding="utf-8") as f:
    CONF = json.load(f)

META = CONF["meta"]
TRACKS = CONF["tracks"]
DATES = CONF["importantDates"]
FEES = CONF["registrationFees"]["categories"]

# Copy official poster unaltered
poster_src = os.path.join(ROOT, "source_materials", "ACMESGA_2027_Official_poster.pdf")
if os.path.exists(poster_src):
    shutil.copy2(poster_src, os.path.join(DL_DIR, "ACMESGA_2027_Official_Poster.pdf"))
    shutil.copy2(poster_src, os.path.join(DL_DIR, "ACMESGA_2027_Call_For_Papers_Flyer.pdf"))

styles = getSampleStyleSheet()
title_style = ParagraphStyle("DocTitle", parent=styles["Heading1"], fontName="Helvetica-Bold", fontSize=18, textColor=colors.HexColor("#0B2545"), alignment=1, spaceAfter=6)
subtitle_style = ParagraphStyle("DocSub", parent=styles["Normal"], fontName="Helvetica-Bold", fontSize=10.5, textColor=colors.HexColor("#1E40AF"), alignment=1, spaceAfter=8)
h2_style = ParagraphStyle("DocH2", parent=styles["Heading2"], fontName="Helvetica-Bold", fontSize=12, textColor=colors.HexColor("#0B2545"), spaceBefore=12, spaceAfter=5)
body_style = ParagraphStyle("DocBody", parent=styles["Normal"], fontName="Helvetica", fontSize=9.2, leading=13, textColor=colors.HexColor("#1E293B"))

# 1. Updated ACMESGA 2027 Brochure PDF
brochure_path = os.path.join(DL_DIR, "ACMESGA_2027_Call_For_Papers_Brochure.pdf")
doc = SimpleDocTemplate(brochure_path, pagesize=letter, rightMargin=40, leftMargin=40, topMargin=36, bottomMargin=36)
story = [
    Paragraph("JIS COLLEGE OF ENGINEERING (AUTONOMOUS), KALYANI", subtitle_style),
    Paragraph("ACMESGA 2027", title_style),
    Paragraph(META["officialName"], ParagraphStyle("FullTitle", parent=body_style, fontName="Helvetica-Bold", fontSize=10.5, alignment=1, spaceAfter=6)),
    Paragraph(f"<b>Dates:</b> {META['dates']} &nbsp;|&nbsp; <b>Mode:</b> {META['mode']} &nbsp;|&nbsp; <b>Venue:</b> {META['venueShort']}", ParagraphStyle("MetaCenter", parent=body_style, alignment=1)),
    Spacer(1, 10),
    Paragraph("ORGANIZED BY", h2_style),
    Paragraph(" • ".join(META["organizers"]) + f" — {META['institution']}", body_style),
    Paragraph("CONFERENCE TRACKS (OFFICIAL SEQUENCE 1–5)", h2_style),
]

track_rows = [[Paragraph("<b>Track</b>", body_style), Paragraph("<b>Scope &amp; Lead Domain</b>", body_style)]]
for t in TRACKS:
    track_rows.append([
        Paragraph(f"<b>Track {t['number']}: {t['name']}</b>", body_style),
        Paragraph(t["shortDesc"], body_style),
    ])
tt = Table(track_rows, colWidths=[215, 315])
tt.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#E2E8F0")),
    ("GRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#CBD5E1")),
    ("TOPPADDING", (0, 0), (-1, -1), 5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
]))
story.extend([tt, Paragraph("IMPORTANT DATES", h2_style)])

date_rows = [[Paragraph("<b>Milestone</b>", body_style), Paragraph("<b>Date</b>", body_style)]]
for d in DATES:
    date_rows.append([Paragraph(d["milestone"], body_style), Paragraph(f"<b>{d['date']}</b>", body_style)])
dt = Table(date_rows, colWidths=[300, 230])
dt.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#0B2545")),
    ("TEXTCOLOR", (0, 0), (-1, 0), colors.white),
    ("GRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#CBD5E1")),
    ("TOPPADDING", (0, 0), (-1, -1), 5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
]))
story.extend([dt, Paragraph("OFFICIAL REGISTRATION FEES", h2_style)])

fee_rows = [[
    Paragraph("<b>Participant Type</b>", body_style),
    Paragraph("<b>Early Bird (INR)</b>", body_style),
    Paragraph("<b>Early Bird (USD)</b>", body_style),
    Paragraph("<b>Late (INR)</b>", body_style),
    Paragraph("<b>Late (USD)</b>", body_style),
]]
for c in FEES:
    fee_rows.append([
        Paragraph(c["label"], body_style),
        Paragraph(c["fees"]["earlyBird"]["india"]["formatted"], body_style),
        Paragraph(c["fees"]["earlyBird"]["other"]["formatted"], body_style),
        Paragraph(c["fees"]["late"]["india"]["formatted"], body_style),
        Paragraph(c["fees"]["late"]["other"]["formatted"], body_style),
    ])
ft = Table(fee_rows, colWidths=[170, 90, 90, 90, 90])
ft.setStyle(TableStyle([
    ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#E2E8F0")),
    ("GRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#CBD5E1")),
    ("TOPPADDING", (0, 0), (-1, -1), 5),
    ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
]))
story.extend([
    ft,
    Spacer(1, 4),
    Paragraph(f"<i>{CONF['registrationFees']['statusNotice']}</i>", ParagraphStyle("SmallNote", parent=body_style, fontSize=8.2)),
    Paragraph("PUBLICATION &amp; PAPER SUBMISSION", h2_style),
    Paragraph(f"<b>Publication:</b> {META['publicationStatement']} (Published in <i>{META['proceedingsSeries']}</i>).", body_style),
    Spacer(1, 4),
    Paragraph(f"<b>Submission Portal (Microsoft CMT):</b> {META['cmtSubmissionUrl']}", body_style),
    Spacer(1, 4),
    Paragraph(f"<b>Call for Reviewers:</b> Experts from academia, industry, and research organizations are invited to express interest in reviewing. Contact: <b>{META['email']}</b>.", body_style),
    Paragraph("CONFERENCE LEADERSHIP &amp; CONVENERS", h2_style),
    Paragraph(
        "<b>General Chair:</b> Prof. (Dr.) Partha Sarkar (Principal, JISCE) &nbsp;|&nbsp; "
        "<b>Convener:</b> Dr. Moumita Pal (HOD, ECE) &nbsp;|&nbsp; "
        "<b>Co-Conveners:</b> Dr. Alok Kumar Shrivastav (HOD, EE) &amp; Dr. Karabi Ganguly (HOD, BME)",
        body_style
    ),
])
doc.build(story)
print(f"Generated {brochure_path}")

# Remove stale root-level/old-fee copies if present
for stale_pdf in [
    "ACMESGA_2027_Brochure_Digital.pdf",
    "ACMESGA_2027_Brochure_Print_Ready.pdf",
    "ACMESGA_2027_Brochure_Review_Draft.pdf",
]:
    p = os.path.join(DL_DIR, stale_pdf)
    if os.path.exists(p):
        os.remove(p)

# 2. Word Reference Template (.docx)
word_path = os.path.join(DL_DIR, "ACMESGA_2027_Paper_Template_Word.docx")
wdoc = docx.Document()
h = wdoc.add_paragraph()
h.alignment = WD_ALIGN_PARAGRAPH.CENTER
hr = h.add_run(f"ACMESGA 2027: {META['officialName']}")
hr.bold = True
hr.font.size = Pt(9.5)
hr.font.color.rgb = RGBColor(0x0B, 0x25, 0x45)

t = wdoc.add_paragraph()
t.alignment = WD_ALIGN_PARAGRAPH.CENTER
tr = t.add_run("Preparation of Manuscripts for ACMESGA 2027 (Reference Formatting Guide)")
tr.bold = True
tr.font.size = Pt(16)

a = wdoc.add_paragraph()
a.alignment = WD_ALIGN_PARAGRAPH.CENTER
a.add_run("First Author Name, Second Author Name\nDepartment, Institution, City, Country\nEmail: acmesga@jiscollege.ac.in")

wdoc.add_heading("Abstract", level=2)
wdoc.add_paragraph(
    f"This reference template outlines standard academic formatting for manuscripts submitted to ACMESGA 2027 "
    f"({META['dates']}, {META['venueShort']}). Submissions are submitted via Microsoft CMT ({META['cmtSubmissionUrl']}). "
    f"Authors of accepted papers should verify final Atlantis Press (part of Springer Nature — Advances in Engineering Research) camera-ready layout specifications upon acceptance notification."
)
wdoc.add_heading("1. Introduction", level=2)
wdoc.add_paragraph("Present original, unpublished research aligned with Track 01 through Track 05.")
wdoc.save(word_path)
print(f"Generated {word_path}")

# 3. LaTeX Reference Package (.zip)
latex_zip_path = os.path.join(DL_DIR, "ACMESGA_2027_LaTeX_Template.zip")
tex_sample = f"""\\documentclass[conference]{{article}}
\\usepackage{{amsmath,amssymb,graphicx}}
\\title{{Paper Title for ACMESGA 2027}}
\\author{{Author Name\\\\Institution, City, Country}}
\\date{{}}
\\begin{{document}}
\\maketitle
\\begin{{abstract}}
Reference manuscript formatting file for {META['officialName']} (ACMESGA 2027), {META['dates']}, {META['venueShort']}.
\\end{{abstract}}
\\section{{Introduction}}
Submit original, unpublished work via Microsoft CMT ({META['cmtSubmissionUrl']}).
Verify final Atlantis Press camera-ready requirements upon acceptance.
\\end{{document}}
"""
readme_txt = (
    f"ACMESGA 2027 - LaTeX Reference Package\n"
    f"Official Website: {META['officialWebsiteUrl']}\n"
    f"Submission Portal (Microsoft CMT): {META['cmtSubmissionUrl']}\n"
    f"Enquiries: {META['email']}\n"
)
with zipfile.ZipFile(latex_zip_path, "w", zipfile.ZIP_DEFLATED) as z:
    z.writestr("acmesga2027_sample.tex", tex_sample)
    z.writestr("README.txt", readme_txt)
print(f"Generated {latex_zip_path}")

# 4. Copyright / Consent Reference Form (PDF)
copyright_path = os.path.join(DL_DIR, "ACMESGA_2027_Copyright_Transfer_Form.pdf")
cdoc = SimpleDocTemplate(copyright_path, pagesize=letter, rightMargin=45, leftMargin=45, topMargin=45, bottomMargin=45)
c_story = [
    Paragraph("AUTHOR CONSENT & COPYRIGHT REFERENCE FORM", title_style),
    Paragraph(f"ACMESGA 2027 — {META['dates']} | {META['venueShort']}", subtitle_style),
    Spacer(1, 10),
    Paragraph(f"<b>Conference:</b> {META['officialName']}", body_style),
    Paragraph(f"<b>Publication Channel:</b> {META['publisher']} — <i>{META['proceedingsSeries']}</i>", body_style),
    Paragraph(f"<b>Notice:</b> {META['publicationStatement']}", body_style),
    Spacer(1, 12),
    Paragraph("<b>Paper Title:</b> _______________________________________________________________", body_style),
    Spacer(1, 8),
    Paragraph("<b>Microsoft CMT Paper ID:</b> _______________________ &nbsp;&nbsp; <b>Track (01–05):</b> ____________", body_style),
    Spacer(1, 12),
    Paragraph("<b>Author Declaration:</b> The undersigned author(s) declare that the submitted manuscript is original, unpublished, and not under concurrent consideration elsewhere. Note: Upon acceptance, publisher-specific Atlantis Press / Springer Nature consent documentation applies.", body_style),
    Spacer(1, 20),
    Paragraph("<b>Corresponding Author Signature:</b> _________________________ &nbsp;&nbsp; <b>Date:</b> _______________", body_style),
]
cdoc.build(c_story)
print(f"Generated {copyright_path}")
