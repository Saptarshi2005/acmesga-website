#!/usr/bin/env python3
"""
Generate Official Downloadable Documents for ACMESGA 2K27:
1. Conference Information Brochure (PDF via ReportLab)
2. Microsoft Word Manuscript Template (.docx via python-docx)
3. LaTeX Template Package (.zip with .tex, .cls, .bib, README)
4. Author Copyright Transfer Form (PDF via ReportLab)
"""
import os
import shutil
import zipfile
from reportlab.lib.pagesizes import letter
from reportlab.lib import colors
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle, PageBreak
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
import docx
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH

os.makedirs("assets/downloads", exist_ok=True)

# -------------------------------------------------------------
# 1. Conference Information Brochure (PDF)
# -------------------------------------------------------------
brochure_path = "assets/downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf"
doc = SimpleDocTemplate(brochure_path, pagesize=letter, rightMargin=40, leftMargin=40, topMargin=40, bottomMargin=40)
styles = getSampleStyleSheet()

title_style = ParagraphStyle(
    'DocTitle',
    parent=styles['Heading1'],
    fontName='Helvetica-Bold',
    fontSize=20,
    textColor=colors.HexColor('#0b2545'),
    alignment=1,
    spaceAfter=8
)

subtitle_style = ParagraphStyle(
    'DocSubTitle',
    parent=styles['Normal'],
    fontName='Helvetica-Bold',
    fontSize=11,
    textColor=colors.HexColor('#d97706'),
    alignment=1,
    spaceAfter=15
)

body_style = ParagraphStyle(
    'DocBody',
    parent=styles['Normal'],
    fontName='Helvetica',
    fontSize=9.5,
    leading=14,
    textColor=colors.HexColor('#1e293b')
)

h2_style = ParagraphStyle(
    'DocH2',
    parent=styles['Heading2'],
    fontName='Helvetica-Bold',
    fontSize=13,
    textColor=colors.HexColor('#0b2545'),
    spaceBefore=12,
    spaceAfter=6
)

story = []

# Title & Institution
story.append(Paragraph("JIS COLLEGE OF ENGINEERING (AUTONOMOUS)", subtitle_style))
story.append(Paragraph("ACMESGA 2K27", title_style))
story.append(Paragraph("3rd International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation", subtitle_style))
story.append(Paragraph("<b>Conference Dates:</b> April 23 – 24, 2027 | <b>Venue:</b> Kalyani, West Bengal, India", ParagraphStyle('CenterBold', alignment=1, fontSize=10, textColor=colors.HexColor('#0b2545'))))
story.append(Spacer(1, 15))

# About
story.append(Paragraph("ABOUT THE CONFERENCE", h2_style))
story.append(Paragraph("The International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation (ACMESGA 2K27) is organized jointly by the Departments of Electrical Engineering, Electronics & Communication Engineering, and Biomedical Engineering at JIS College of Engineering. The conference brings together leading academicians, scientists, and industry leaders to discuss groundbreaking AI-driven engineering innovations.", body_style))
story.append(Spacer(1, 10))

# Core Tracks Table
story.append(Paragraph("CONFERENCE TRACKS", h2_style))
track_data = [
    [Paragraph("<b>Track</b>", body_style), Paragraph("<b>Research Scope</b>", body_style)],
    [Paragraph("<b>Track 1: Device, Comm &amp; Sensor Networks</b>", body_style), Paragraph("5G/6G Networks, IoT Architectures, Wireless Sensors, Antenna Design, Smart Cities, Satellite Comm.", body_style)],
    [Paragraph("<b>Track 2: Energy Engineering &amp; Autonomous System</b>", body_style), Paragraph("Smart Microgrids, Renewable Integration, Power Electronics, EV Infrastructure, Robotics &amp; Drones.", body_style)],
    [Paragraph("<b>Track 3: Signal Processing &amp; Medical Electronics</b>", body_style), Paragraph("Biomedical Signal Telemetry (ECG/EEG), Health Informatics, Medical Imaging, Wearables, Neural Interfaces.", body_style)],
    [Paragraph("<b>Track 4: AI &amp; ML &amp; Mathematical Models</b>", body_style), Paragraph("Deep Learning, NLP, Computer Vision, Explainable AI, Quantum Computing, Healthcare AI.", body_style)],
    [Paragraph("<b>Track 5: Recent Trends in Science and Technology</b>", body_style), Paragraph("Cybersecurity, Blockchain, Nanotechnology, AR/VR, Digital Twins, Green Sustainable Computing.", body_style)]
]
t = Table(track_data, colWidths=[200, 330])
t.setStyle(TableStyle([
    ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#f1f5f9')),
    ('TEXTCOLOR', (0, 0), (-1, -1), colors.HexColor('#0f172a')),
    ('BOTTOMPADDING', (0, 0), (-1, -1), 6),
    ('TOPPADDING', (0, 0), (-1, -1), 6),
    ('GRID', (0, 0), (-1, -1), 0.5, colors.HexColor('#cbd5e1')),
]))
story.append(t)
story.append(Spacer(1, 15))

# Important Dates Table
story.append(Paragraph("IMPORTANT DATES", h2_style))
dates_data = [
    [Paragraph("<b>Milestone</b>", body_style), Paragraph("<b>Deadline Date</b>", body_style), Paragraph("<b>Status</b>", body_style)],
    [Paragraph("Full Paper Submission Deadline", body_style), Paragraph("January 31, 2027", body_style), Paragraph("Open via Microsoft CMT", body_style)],
    [Paragraph("Notification of Peer Review Acceptance", body_style), Paragraph("February 15, 2027", body_style), Paragraph("Scheduled", body_style)],
    [Paragraph("Camera-Ready Paper Submission", body_style), Paragraph("March 15, 2027", body_style), Paragraph("Scheduled", body_style)],
    [Paragraph("Registration Deadline", body_style), Paragraph("March 31, 2027", body_style), Paragraph("Scheduled", body_style)],
    [Paragraph("Conference Days", body_style), Paragraph("April 23 – 24, 2027", body_style), Paragraph("Confirmed", body_style)]
]
dt = Table(dates_data, colWidths=[230, 160, 140])
dt.setStyle(TableStyle([
    ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#0b2545')),
    ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
    ('GRID', (0, 0), (-1, -1), 0.5, colors.HexColor('#cbd5e1')),
    ('BOTTOMPADDING', (0, 0), (-1, -1), 5),
    ('TOPPADDING', (0, 0), (-1, -1), 5),
]))
story.append(dt)
story.append(Spacer(1, 15))

# Contact Information
story.append(Paragraph("CONFERENCE SECRETARIAT & CONTACTS", h2_style))
story.append(Paragraph("<b>Official Email:</b> acmesga@jiscollege.ac.in<br/><b>Convener:</b> Dr. Moumita Pal (ECE) — head_ece@jisgroup.org<br/><b>Co-Conveners:</b> Dr. Alok Kumar Shrivastav (EE) & Dr. Karabi Ganguly (BME)<br/><b>General Chair:</b> Prof. (Dr.) Partha Sarkar, Principal, JISCE<br/><b>Proceedings Series:</b> Advances in Engineering Research (Atlantis Press / Springer Nature)<br/><b>Venue:</b> Block A, Phase III, Kalyani, Nadia, West Bengal 741235, India", body_style))

digital_brochure = "assets/downloads/ACMESGA_2027_Brochure_Digital.pdf"
if os.path.exists(digital_brochure):
    shutil.copyfile(digital_brochure, brochure_path)
    print(f"Copied comprehensive 6-page brochure to {brochure_path}")
else:
    doc.build(story)
    print(f"Generated {brochure_path}")


# -------------------------------------------------------------
# 2. Microsoft Word Manuscript Template (.docx)
# -------------------------------------------------------------
word_path = "assets/downloads/ACMESGA_2027_Paper_Template_Word.docx"
wdoc = docx.Document()

# Set 1 inch margins
sections = wdoc.sections
for s in sections:
    s.top_margin = Inches(1)
    s.bottom_margin = Inches(1)
    s.left_margin = Inches(1)
    s.right_margin = Inches(1)

# Header Notice
head_p = wdoc.add_paragraph()
head_run = head_p.add_run("ACMESGA 2K27: International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation\nJIS College of Engineering, Kalyani, West Bengal | April 23–24, 2027")
head_run.font.name = 'Arial'
head_run.font.size = Pt(8.5)
head_run.font.color.rgb = RGBColor(100, 116, 139)
head_p.alignment = WD_ALIGN_PARAGRAPH.CENTER

wdoc.add_paragraph().paragraph_format.space_after = Pt(12)

# Paper Title
title_p = wdoc.add_paragraph()
title_run = title_p.add_run("Preparation of Papers for ACMESGA 2K27 Conference Proceedings (Title in 18pt Bold)")
title_run.font.name = 'Arial'
title_run.font.size = Pt(18)
title_run.bold = True
title_run.font.color.rgb = RGBColor(11, 37, 69)
title_p.alignment = WD_ALIGN_PARAGRAPH.CENTER

# Authors
auth_p = wdoc.add_paragraph()
auth_run = auth_p.add_run("First Author, Second Author, and Third Author\nDepartment of Electrical / Electronics / Biomedical Engineering\nJIS College of Engineering, Kalyani, India\n{first.author, second.author}@example.edu")
auth_run.font.name = 'Arial'
auth_run.font.size = Pt(10)
auth_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
auth_p.paragraph_format.space_after = Pt(18)

# Abstract
abs_p = wdoc.add_paragraph()
abs_head = abs_p.add_run("Abstract— ")
abs_head.bold = True
abs_run = abs_p.add_run("This electronic document is a formatting template for authors submitting full research manuscripts to the ACMESGA 2K27 conference. The abstract must provide a concise overview of the problem statement, proposed methodology, key simulation or experimental results, and significance in the domain of communication, medical electronics, or smart grid automation. Manuscripts must not exceed 6 to 8 pages including references.")
abs_p.paragraph_format.space_after = Pt(8)

# Keywords
kw_p = wdoc.add_paragraph()
kw_head = kw_p.add_run("Keywords— ")
kw_head.bold = True
kw_run = kw_p.add_run("Artificial Intelligence, Smart Grids, Medical Electronics, IoT, 5G Wireless, Renewable Energy.")
kw_p.paragraph_format.space_after = Pt(16)

# Section I: Introduction
s1 = wdoc.add_heading("I. INTRODUCTION", level=1)
s1_p = wdoc.add_paragraph("This template provides authors with the specifications for conference papers. When preparing your paper, ensure that all equations, tables, figures, and bibliographic citations strictly adhere to these guidelines. Papers must be submitted in PDF format via the Microsoft CMT portal.")

# Section II: Guidelines
s2 = wdoc.add_heading("II. SUBMISSION GUIDELINES & PEER REVIEW", level=1)
s2_p = wdoc.add_paragraph("All submissions undergo a rigorous double-blind peer review process conducted by the Technical Program Committee. Do not include author names or institutional affiliations in initial blind review drafts.")

wdoc.save(word_path)
print(f"Generated {word_path}")


# -------------------------------------------------------------
# 3. LaTeX Template Package (.zip)
# -------------------------------------------------------------
latex_zip_path = "assets/downloads/ACMESGA_2027_LaTeX_Template.zip"

tex_sample = r"""\documentclass[conference]{IEEEtran}
\usepackage{cite}
\usepackage{amsmath,amssymb,amsfonts}
\usepackage{algorithmic}
\usepackage{graphicx}
\usepackage{textcomp}
\usepackage{xcolor}

\begin{document}

\title{Paper Title for ACMESGA 2K27 Conference Proceedings}

\author{\IEEEauthorblockN{Anonymous Authors for Double-Blind Review}
\IEEEauthorblockA{\textit{Affiliation Track Hidden for Review}}
}

\maketitle

\begin{abstract}
This sample document demonstrates the formatting standards for the 3rd International Conference on Advances in Communication, Medical Electronics \& Smart Grid Automation (ACMESGA 2K27), hosted at JIS College of Engineering, Kalyani, West Bengal. Manuscripts must present original research findings across any of the five official tracks.
\end{abstract}

\begin{IEEEkeywords}
Communication, Medical Electronics, Smart Grids, Artificial Intelligence, Robotics.
\end{IEEEkeywords}

\section{Introduction}
ACMESGA 2K27 provides an international platform for researchers to present advances in engineering and healthcare technology.

\section{Methodology}
Detail mathematical models, algorithmic architecture, and experimental testbed setups in this section.

\section{Results and Discussion}
Present simulation results, comparative benchmarks, and empirical validations.

\section{Conclusion}
Summarize principal findings and outline future research directions.

\bibliographystyle{IEEEtran}
\bibliography{references}

\end{document}
"""

bib_sample = r"""@article{sample2026,
  author = {Pal, M. and Shrivastav, A. K. and Ganguly, K.},
  title = {Recent Advances in Interdisciplinary Engineering Systems},
  journal = {Proceedings of ACMESGA},
  year = {2026},
  volume = {2},
  pages = {1--8}
}
"""

readme_txt = """ACMESGA 2K27 - LaTeX Template Package
International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation
JIS College of Engineering, Kalyani, West Bengal | April 23-24, 2027

Contents:
1. acmesga2027_sample.tex - Master LaTeX manuscript template
2. references.bib         - Sample BibTeX bibliographic references file
3. README.txt             - Compilation and formatting instructions

Compilation Instructions:
- Use pdflatex or xelatex to compile acmesga2027_sample.tex
- Run bibtex acmesga2027_sample
- Run pdflatex twice to resolve cross-references

Upload your finalized PDF to the official Microsoft CMT portal:
https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex
"""

with zipfile.ZipFile(latex_zip_path, 'w', zipfile.ZIP_DEFLATED) as z:
    z.writestr("acmesga2027_sample.tex", tex_sample)
    z.writestr("references.bib", bib_sample)
    z.writestr("README.txt", readme_txt)

print(f"Generated {latex_zip_path}")


# -------------------------------------------------------------
# 4. Author Copyright Transfer Form (PDF)
# -------------------------------------------------------------
copyright_path = "assets/downloads/ACMESGA_2027_Copyright_Transfer_Form.pdf"
cdoc = SimpleDocTemplate(copyright_path, pagesize=letter, rightMargin=45, leftMargin=45, topMargin=45, bottomMargin=45)
c_story = []

c_story.append(Paragraph("JIS COLLEGE OF ENGINEERING (AUTONOMOUS)", subtitle_style))
c_story.append(Paragraph("AUTHOR COPYRIGHT TRANSFER & CONSENT DECLARATION", title_style))
c_story.append(Paragraph("ACMESGA 2K27 — April 23–24, 2027", subtitle_style))
c_story.append(Spacer(1, 15))

c_story.append(Paragraph("<b>Paper Title:</b> __________________________________________________________________________________", body_style))
c_story.append(Spacer(1, 8))
c_story.append(Paragraph("<b>Paper CMT ID:</b> ______________________ | <b>Conference Track:</b> _______________________________", body_style))
c_story.append(Spacer(1, 8))
c_story.append(Paragraph("<b>Corresponding Author Name:</b> ________________________________________________________", body_style))
c_story.append(Spacer(1, 8))
c_story.append(Paragraph("<b>Institution / Affiliation:</b> ____________________________________________________________", body_style))
c_story.append(Spacer(1, 15))

c_story.append(Paragraph("DECLARATION BY AUTHORS", h2_style))
c_story.append(Paragraph("1. The undersigned author(s) confirm that the manuscript submitted to ACMESGA 2K27 represents original research that has neither been published previously nor is under consideration elsewhere.<br/><br/>2. The paper adheres to international academic anti-plagiarism standards (similarity index strictly under 15% as verified via Turnitin/iThenticate).<br/><br/>3. The author(s) hereby grant permission to JIS College of Engineering and its designated publication partners (including Atlantis Press, part of Springer Nature) to publish, reproduce, and distribute the manuscript in the conference proceedings volume.<br/><br/>4. At least one author agrees to register and present the paper during the scheduled conference technical sessions (in-person or approved virtual mode).", body_style))
c_story.append(Spacer(1, 40))

sig_data = [
    [Paragraph("<b>Signature of Corresponding Author:</b>", body_style), Paragraph("<b>Date:</b> ________________________", body_style)],
    [Paragraph("__________________________________________", body_style), Paragraph("<b>Place:</b> _______________________", body_style)]
]
st = Table(sig_data, colWidths=[300, 230])
c_story.append(st)

cdoc.build(c_story)
print(f"Generated {copyright_path}")
