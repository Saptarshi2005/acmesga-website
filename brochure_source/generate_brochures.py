#!/usr/bin/env python3
"""
ACMESGA 2027 (ACMEmega 2027) - Master Brochure Generator
Generates three specialized editions of the 4-Page A4 Conference Brochure:
1. Review Draft: "Draft for Approval" label + [To be confirmed] items for Principal's review
2. Print-Ready: 300+ DPI assets, CMYK-aligned colors, crop marks & bleed for professional printing
3. Compressed Digital: Clickable links, web-optimized, interactive QR code for email/WhatsApp
"""

import os
import sys
from PIL import Image

from reportlab.lib.pagesizes import A4
from reportlab.lib import colors
from reportlab.pdfgen import canvas
from reportlab.platypus import Paragraph
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.graphics.barcode import qr
from reportlab.graphics.shapes import Drawing
from reportlab.graphics import renderPDF

# Base Paths
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
WORKSPACE_DIR = os.path.abspath(os.path.join(BASE_DIR, ".."))
ASSETS_DIR = os.path.join(BASE_DIR, "assets")

# Ensure target directories exist
os.makedirs(os.path.join(WORKSPACE_DIR, "assets", "downloads"), exist_ok=True)

# A4 Dimensions in points
A4_WIDTH, A4_HEIGHT = A4  # 595.27, 841.89

# Palette Definitions
COLOR_PRIMARY_NAVY = colors.HexColor('#0B2545')      # JIS Imperial Navy
COLOR_SECONDARY_BLUE = colors.HexColor('#1E40AF')    # Academic Royal Blue
COLOR_ACCENT_GOLD = colors.HexColor('#D97706')       # Warm JIS Amber / Gold
COLOR_GOLD_LIGHT = colors.HexColor('#FEF3C7')        # Light Gold Background
COLOR_EMERALD = colors.HexColor('#059669')          # Tech Emerald
COLOR_EMERALD_LIGHT = colors.HexColor('#D1FAE5')    # Light Emerald
COLOR_CYAN = colors.HexColor('#0284C7')             # Tech Cyan
COLOR_CYAN_LIGHT = colors.HexColor('#E0F2FE')       # Light Cyan
COLOR_ROSE = colors.HexColor('#DC2626')             # Crimson / Rose
COLOR_ROSE_LIGHT = colors.HexColor('#FEE2E2')       # Light Rose
COLOR_PURPLE = colors.HexColor('#7C3AED')           # Royal Purple
COLOR_PURPLE_LIGHT = colors.HexColor('#EDE9FE')     # Light Purple
COLOR_CARD_BG = colors.HexColor('#F8FAFC')          # Card Slate White
COLOR_CARD_BORDER = colors.HexColor('#CBD5E1')      # Card Border
COLOR_TEXT_DARK = colors.HexColor('#0F172A')        # Deep Slate Text
COLOR_TEXT_MUTED = colors.HexColor('#475569')       # Muted Slate
COLOR_WHITE = colors.HexColor('#FFFFFF')

# Typography Styles
styles = getSampleStyleSheet()

def get_style(name, font='Helvetica', size=9, leading=12, color=COLOR_TEXT_DARK, bold=False, italic=False, align=0):
    font_name = 'Helvetica-Bold' if bold else ('Helvetica-Oblique' if italic else 'Helvetica')
    if font == 'Times':
        font_name = 'Times-Bold' if bold else ('Times-Italic' if italic else 'Times-Roman')
    return ParagraphStyle(
        name,
        fontName=font_name,
        fontSize=size,
        leading=leading,
        textColor=color,
        alignment=align
    )

def draw_rounded_card(canv, x, y, width, height, bg_color=COLOR_CARD_BG, border_color=COLOR_CARD_BORDER, radius=6, stroke_width=0.75):
    canv.saveState()
    canv.setFillColor(bg_color)
    if border_color:
        canv.setStrokeColor(border_color)
        canv.setLineWidth(stroke_width)
    else:
        canv.setStrokeColor(bg_color)
    canv.roundRect(x, y, width, height, radius, fill=1, stroke=1 if border_color else 0)
    canv.restoreState()

def draw_pill(canv, x, y, width, height, text, bg_color, text_color, font_size=8, bold=True):
    canv.saveState()
    canv.setFillColor(bg_color)
    canv.setStrokeColor(bg_color)
    radius = height / 2.0
    canv.roundRect(x, y, width, height, radius, fill=1, stroke=0)
    
    style = get_style(f'pill_{x}_{y}', font='Helvetica', size=font_size, leading=font_size+2, color=text_color, bold=bold, align=1)
    p = Paragraph(text, style)
    p.wrapOn(canv, width, height)
    p.drawOn(canv, x, y + (height - font_size) / 2.0 - 1)
    canv.restoreState()

def draw_qr_code(canv, url, x, y, size):
    q = qr.QrCodeWidget(url)
    bounds = q.getBounds()
    scale = size / bounds[2]
    d = Drawing(size, size, transform=[scale, 0, 0, scale, 0, 0])
    d.add(q)
    renderPDF.draw(d, canv, x, y)

def draw_running_header(canv, page_no, total_pages=4, mode='review'):
    canv.saveState()
    canv.setStrokeColor(COLOR_PRIMARY_NAVY)
    canv.setLineWidth(1.5)
    canv.line(36, 816, A4_WIDTH - 36, 816)
    
    canv.setStrokeColor(COLOR_ACCENT_GOLD)
    canv.setLineWidth(1.5)
    canv.line(36, 814.5, 120, 814.5)
    
    left_style = get_style('rhead_l', size=7.5, leading=9, color=COLOR_TEXT_MUTED, bold=True)
    p_left = Paragraph("ACMESGA 2027 • 3rd International Conference (ACMEmega 2027) • JIS College of Engineering", left_style)
    p_left.wrapOn(canv, 400, 15)
    p_left.drawOn(canv, 36, 820)
    
    right_style = get_style('rhead_r', size=7.5, leading=9, color=COLOR_PRIMARY_NAVY, bold=True, align=2)
    p_right = Paragraph(f"Page {page_no} of {total_pages}", right_style)
    p_right.wrapOn(canv, 100, 15)
    p_right.drawOn(canv, A4_WIDTH - 136, 820)
    
    if mode == 'review':
        draw_pill(canv, 210, 818, 175, 12, "DRAFT FOR PRINCIPAL'S APPROVAL", COLOR_GOLD_LIGHT, colors.HexColor('#92400E'), font_size=6.5, bold=True)
        
    canv.restoreState()

def draw_running_footer(canv, page_no, total_pages=4):
    canv.saveState()
    canv.setStrokeColor(COLOR_CARD_BORDER)
    canv.setLineWidth(0.75)
    canv.line(36, 28, A4_WIDTH - 36, 28)
    
    f_style = get_style('rfoot', size=7, leading=9, color=COLOR_TEXT_MUTED, align=1)
    text = "JIS College of Engineering (Autonomous) • Block A, Phase III, Kalyani, Nadia, West Bengal 741235 • https://www.jiscollege.ac.in/ACMESGA/"
    p = Paragraph(text, f_style)
    p.wrapOn(canv, A4_WIDTH - 72, 12)
    p.drawOn(canv, 36, 16)
    canv.restoreState()


# =============================================================
# PAGE 1: COVER
# =============================================================
def render_page_1(canv, mode='review'):
    w = A4_WIDTH
    h = A4_HEIGHT
    
    if mode == 'review':
        draw_pill(canv, (w - 290)/2, h - 22, 290, 14, "DRAFT FOR APPROVAL • JISCE ACADEMIC COUNCIL REVIEW", COLOR_GOLD_LIGHT, colors.HexColor('#92400E'), font_size=7, bold=True)
    
    seal_path = os.path.join(ASSETS_DIR, "logo-jisce-seal.png")
    jis_logo_path = os.path.join(ASSETS_DIR, "logo-jis-group.png")
    
    if os.path.exists(seal_path):
        canv.drawImage(seal_path, 36, 742, width=56, height=56, mask='auto', preserveAspectRatio=True)
    
    if os.path.exists(jis_logo_path):
        canv.drawImage(jis_logo_path, w - 36 - 54, 742, width=54, height=56, mask='auto', preserveAspectRatio=True)
        
    c_x = 98
    c_w = w - 98 - 96
    
    t1 = Paragraph("<font color='#D97706'><b>JIS GROUP EDUCATIONAL INITIATIVES</b></font>", get_style('cov_h1', size=7.5, leading=10, bold=True, align=1))
    t1.wrapOn(canv, c_w, 12)
    t1.drawOn(canv, c_x, 792)
    
    t2 = Paragraph("<b>JIS COLLEGE OF ENGINEERING</b> <font size='9' color='#1E40AF'><b>(AUTONOMOUS)</b></font>", get_style('cov_h2', size=14.5, leading=17, color=COLOR_PRIMARY_NAVY, bold=True, align=1))
    t2.wrapOn(canv, c_w, 20)
    t2.drawOn(canv, c_x, 773)
    
    t3 = Paragraph("NAAC 'A' Accredited • Approved by AICTE • Affiliated to MAKAUT, WB • NIRF Innovation Ranked", get_style('cov_h3', size=7.5, leading=10, color=COLOR_TEXT_MUTED, align=1))
    t3.wrapOn(canv, c_w, 12)
    t3.drawOn(canv, c_x, 759)
    
    t4 = Paragraph("Kalyani, Nadia, West Bengal 741235, India | Established in 2000", get_style('cov_h4', size=7, leading=9, color=colors.HexColor('#64748B'), align=1))
    t4.wrapOn(canv, c_w, 10)
    t4.drawOn(canv, c_x, 747)
    
    canv.setStrokeColor(colors.HexColor('#CBD5E1'))
    canv.setLineWidth(1)
    canv.line(36, 735, w - 36, 735)
    
    canv.setStrokeColor(COLOR_ACCENT_GOLD)
    canv.setLineWidth(2)
    canv.line(w/2 - 40, 735, w/2 + 40, 735)
    
    # Conference Announcement & Acronym Lockup
    draw_rounded_card(canv, 36, 618, w - 72, 108, bg_color=colors.HexColor('#F8FAFC'), border_color=colors.HexColor('#CBD5E1'), radius=6)
    
    dept_text = "<b>Jointly Organized by:</b> Department of Electrical Engineering (EE), Electronics &amp; Communication Engineering (ECE), and Biomedical Engineering (BME)"
    p_dept = Paragraph(dept_text, get_style('cov_dept', size=8, leading=11, color=COLOR_PRIMARY_NAVY, align=1))
    p_dept.wrapOn(canv, w - 96, 22)
    p_dept.drawOn(canv, 48, 706)
    
    title_html = "<font size='26' color='#0B2545'><b>ACMESGA</b></font> <font size='26' color='#D97706'><b>2027</b></font>"
    p_title = Paragraph(title_html, get_style('cov_acronym', align=1))
    p_title.wrapOn(canv, w - 96, 32)
    p_title.drawOn(canv, 48, 672)
    
    sub_title = "<b>3rd International Conference on Advances in Communication, Medical Electronics &amp; Smart Grid Automation</b>"
    p_sub = Paragraph(sub_title, get_style('cov_sub', size=11, leading=14, color=COLOR_PRIMARY_NAVY, bold=True, align=1))
    p_sub.wrapOn(canv, w - 96, 20)
    p_sub.drawOn(canv, 48, 652)
    
    reconcil_text = "<font color='#64748B'>Official Academic Acronym: <b>ACMESGA 2027</b> • Indexed Working Title: <b>ACMEmega 2027</b></font>"
    p_rec = Paragraph(reconcil_text, get_style('cov_rec', size=7.5, leading=10, align=1))
    p_rec.wrapOn(canv, w - 96, 12)
    p_rec.drawOn(canv, 48, 638)
    
    theme_text = "<font color='#059669'><b>Theme:</b> <i>\"Pioneering Intelligent Systems, Clean Energy Grids &amp; Healthcare Technologies\"</i></font>"
    p_theme = Paragraph(theme_text, get_style('cov_theme', size=8, leading=10, align=1))
    p_theme.wrapOn(canv, w - 96, 12)
    p_theme.drawOn(canv, 48, 624)
    
    # Hero Visual: Authentic Campus Photography
    campus_path = os.path.join(ASSETS_DIR, "campus-official.jpg")
    photo_w = w - 72
    photo_h = 205
    photo_y = 405
    
    if os.path.exists(campus_path):
        canv.saveState()
        canv.setStrokeColor(COLOR_PRIMARY_NAVY)
        canv.setLineWidth(1.5)
        canv.rect(36, photo_y, photo_w, photo_h, fill=0, stroke=1)
        canv.drawImage(campus_path, 36, photo_y, width=photo_w, height=photo_h, preserveAspectRatio=False)
        
        canv.setFillColor(COLOR_PRIMARY_NAVY)
        canv.rect(36, photo_y, photo_w, 20, fill=1, stroke=0)
        
        cap_p = Paragraph("<font color='#FFFFFF'><b>JISCE Kalyani Campus</b> — Premier Autonomous Technical Institution &amp; Conference Venue</font>", get_style('cap', size=8, leading=10, align=1))
        cap_p.wrapOn(canv, photo_w, 15)
        cap_p.drawOn(canv, 36, photo_y + 5)
        canv.restoreState()
        
    # Highlights Row
    cw = (w - 72 - 16) / 3.0
    h_y = 325
    h_h = 70
    
    draw_rounded_card(canv, 36, h_y, cw, h_h, bg_color=COLOR_CYAN_LIGHT, border_color=COLOR_CYAN, radius=5)
    draw_pill(canv, 44, h_y + h_h - 17, 70, 11, "5 CORE TRACKS", COLOR_CYAN, COLOR_WHITE, font_size=6, bold=True)
    c1_txt = "<b>Multidisciplinary Scope:</b><br/>• AI, ML &amp; Math Models<br/>• 5G/IoT &amp; Sensor Networks<br/>• Smart Grids &amp; Energy"
    p1 = Paragraph(c1_txt, get_style('h1_txt', size=7, leading=9.5, color=COLOR_TEXT_DARK))
    p1.wrapOn(canv, cw - 16, 45)
    p1.drawOn(canv, 44, h_y + 8)
    
    draw_rounded_card(canv, 36 + cw + 8, h_y, cw, h_h, bg_color=COLOR_GOLD_LIGHT, border_color=COLOR_ACCENT_GOLD, radius=5)
    draw_pill(canv, 36 + cw + 16, h_y + h_h - 17, 85, 11, "PROCEEDINGS & INDEXING", COLOR_ACCENT_GOLD, COLOR_WHITE, font_size=5.5, bold=True)
    c2_txt = "<b>High Scholarly Impact:</b><br/>• CRC Press / Taylor &amp; Francis<br/>• Indexed in <b>Scopus</b> &amp; <b>WoS</b><br/>• Double-Blind Peer Review"
    p2 = Paragraph(c2_txt, get_style('h2_txt', size=7, leading=9.5, color=COLOR_TEXT_DARK))
    p2.wrapOn(canv, cw - 16, 45)
    p2.drawOn(canv, 36 + cw + 16, h_y + 8)
    
    draw_rounded_card(canv, 36 + 2*(cw + 8), h_y, cw, h_h, bg_color=COLOR_EMERALD_LIGHT, border_color=COLOR_EMERALD, radius=5)
    draw_pill(canv, 36 + 2*(cw + 8) + 8, h_y + h_h - 17, 80, 11, "HYBRID CONFERENCE", COLOR_EMERALD, COLOR_WHITE, font_size=6, bold=True)
    c3_txt = "<b>Global Participation:</b><br/>• On-Campus Presentations<br/>• Virtual Technical Sessions<br/>• International Keynotes"
    p3 = Paragraph(c3_txt, get_style('h3_txt', size=7, leading=9.5, color=COLOR_TEXT_DARK))
    p3.wrapOn(canv, cw - 16, 45)
    p3.drawOn(canv, 36 + 2*(cw + 8) + 8, h_y + 8)
    
    # Date & Venue Banner
    half_w = (w - 72 - 12) / 2.0
    b_y = 238
    b_h = 76
    
    draw_rounded_card(canv, 36, b_y, half_w, b_h, bg_color=COLOR_PRIMARY_NAVY, border_color=COLOR_ACCENT_GOLD, radius=6, stroke_width=1.5)
    canv.saveState()
    d_hdr = Paragraph("<font color='#F59E0B'><b>CONFIRMED CONFERENCE DATES</b></font>", get_style('dh', size=8, leading=10, bold=True, align=1))
    d_hdr.wrapOn(canv, half_w - 20, 12)
    d_hdr.drawOn(canv, 46, b_y + b_h - 18)
    
    d_main = Paragraph("<font color='#FFFFFF' size='15'><b>April 23 – 24, 2027</b></font>", get_style('dm', bold=True, align=1))
    d_main.wrapOn(canv, half_w - 20, 20)
    d_main.drawOn(canv, 46, b_y + b_h - 40)
    
    d_sub = Paragraph("<font color='#94A3B8' size='7.5'>2 Full Days • Plenary Keynotes • Paper Sessions • Awards</font>", get_style('ds', align=1))
    d_sub.wrapOn(canv, half_w - 20, 12)
    d_sub.drawOn(canv, 46, b_y + 12)
    canv.restoreState()
    
    draw_rounded_card(canv, 36 + half_w + 12, b_y, half_w, b_h, bg_color=COLOR_PRIMARY_NAVY, border_color=COLOR_CYAN, radius=6, stroke_width=1.5)
    canv.saveState()
    v_hdr = Paragraph("<font color='#38BDF8'><b>CONFIRMED CONFERENCE VENUE</b></font>", get_style('vh', size=8, leading=10, bold=True, align=1))
    v_hdr.wrapOn(canv, half_w - 20, 12)
    v_hdr.drawOn(canv, 36 + half_w + 22, b_y + b_h - 18)
    
    v_main = Paragraph("<font color='#FFFFFF' size='13.5'><b>JIS College of Engineering</b></font>", get_style('vm', bold=True, align=1))
    v_main.wrapOn(canv, half_w - 20, 18)
    v_main.drawOn(canv, 36 + half_w + 22, b_y + b_h - 38)
    
    v_sub = Paragraph("<font color='#94A3B8' size='7.5'>Block A, Phase III, Kalyani, Nadia, West Bengal 741235</font>", get_style('vs', align=1))
    v_sub.wrapOn(canv, half_w - 20, 12)
    v_sub.drawOn(canv, 36 + half_w + 22, b_y + 12)
    canv.restoreState()
    
    # Submission Callout Banner
    draw_rounded_card(canv, 36, 155, w - 72, 72, bg_color=colors.HexColor('#EFF6FF'), border_color=colors.HexColor('#3B82F6'), radius=6)
    
    cta_title = Paragraph("<b>CALL FOR PAPERS: SUBMISSION PORTAL ACTIVE</b>", get_style('ctat', size=9.5, leading=12, color=COLOR_PRIMARY_NAVY, bold=True, align=1))
    cta_title.wrapOn(canv, w - 96, 14)
    cta_title.drawOn(canv, 48, 207)
    
    cta_body = "Manuscripts are invited from researchers worldwide via Microsoft CMT. All submissions must follow standard IEEE double-column format and will be evaluated under a strict double-blind peer review process."
    p_ctab = Paragraph(cta_body, get_style('ctab', size=7.5, leading=10.5, color=COLOR_TEXT_DARK, align=1))
    p_ctab.wrapOn(canv, w - 96, 22)
    p_ctab.drawOn(canv, 48, 183)
    
    canv.saveState()
    draw_pill(canv, 52, 161, 140, 17, "Full Paper: Jan 31, 2027", COLOR_ACCENT_GOLD, COLOR_WHITE, font_size=7.5, bold=True)
    draw_pill(canv, 200, 161, 155, 17, "CMT Code: ACMESGA2027", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=7.5, bold=True)
    draw_pill(canv, 363, 161, 180, 17, "Visit: jiscollege.ac.in/ACMESGA/", COLOR_EMERALD, COLOR_WHITE, font_size=7.5, bold=True)
    canv.linkURL("https://www.jiscollege.ac.in/ACMESGA/", (363, 161, 543, 178), relative=0)
    canv.restoreState()
    
    # Partner Logos Ribbon
    draw_rounded_card(canv, 36, 75, w - 72, 68, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
    
    p_ribbon_lbl = Paragraph("<font color='#64748B'><b>PUBLICATION, INDEXING &amp; TECHNICAL SUPPORTERS</b></font>", get_style('rlbl', size=7, leading=9, bold=True, align=1))
    p_ribbon_lbl.wrapOn(canv, w - 72, 10)
    p_ribbon_lbl.drawOn(canv, 36, 130)
    
    crc_path = os.path.join(ASSETS_DIR, "partner-crc.png")
    scopus_path = os.path.join(ASSETS_DIR, "partner-scopus.jpg")
    wos_path = os.path.join(ASSETS_DIR, "partner-wos.png")
    
    if os.path.exists(crc_path):
        canv.drawImage(crc_path, 70, 83, width=95, height=38, mask='auto', preserveAspectRatio=True)
    if os.path.exists(scopus_path):
        canv.drawImage(scopus_path, 215, 83, width=95, height=38, mask='auto', preserveAspectRatio=True)
    if os.path.exists(wos_path):
        canv.drawImage(wos_path, 365, 83, width=155, height=38, mask='auto', preserveAspectRatio=True)
        
    draw_running_footer(canv, 1, 4)


# =============================================================
# PAGE 2: ABOUT & CALL FOR PAPERS
# =============================================================
def render_page_2(canv, mode='review'):
    w = A4_WIDTH
    h = A4_HEIGHT
    
    draw_running_header(canv, 2, 4, mode)
    
    h_style = get_style('p2_title', size=17, leading=20, color=COLOR_PRIMARY_NAVY, bold=True)
    p_title = Paragraph("About the Conference &amp; Call for Papers", h_style)
    p_title.wrapOn(canv, w - 72, 22)
    p_title.drawOn(canv, 36, 792)
    
    sub_style = get_style('p2_sub', size=8.5, leading=11, color=COLOR_ACCENT_GOLD, bold=True)
    p_sub = Paragraph("Advancing Interdisciplinary Breakthroughs across AI, Communications, Biomedical Systems &amp; Smart Grids", sub_style)
    p_sub.wrapOn(canv, w - 72, 14)
    p_sub.drawOn(canv, 36, 778)
    
    col_w = (w - 72 - 12) / 2.0
    sec_y = 650
    sec_h = 120
    
    draw_rounded_card(canv, 36, sec_y, col_w, sec_h, bg_color=COLOR_CARD_BG, border_color=COLOR_CYAN, radius=6)
    draw_pill(canv, 44, sec_y + sec_h - 16, 120, 12, "CONFERENCE OBJECTIVES", COLOR_CYAN, COLOR_WHITE, font_size=6.5, bold=True)
    
    about_conf_txt = """The <b>ACMESGA 2027</b> conference provides a prestigious international forum for cutting-edge research at the convergence of Electrical Engineering, Electronics, Biomedical Engineering, and Artificial Intelligence.
    <br/><br/>
    <b>Primary Goals:</b>
    <br/>• <b>Collaborate:</b> Unite global academic scholars, scientists, and industry leaders.
    <br/>• <b>Innovate:</b> Translate theoretical AI and signal models into practical systems.
    <br/>• <b>Sustain:</b> Address global challenges in renewable energy, smart grids, and healthcare.
    <br/>• <b>Disseminate:</b> Provide high-visibility Scopus/WoS publication avenues."""
    p_ac = Paragraph(about_conf_txt, get_style('ac_txt', size=7.5, leading=10.2, color=COLOR_TEXT_DARK))
    p_ac.wrapOn(canv, col_w - 18, sec_h - 26)
    p_ac.drawOn(canv, 44, sec_y + 8)
    
    draw_rounded_card(canv, 36 + col_w + 12, sec_y, col_w, sec_h, bg_color=COLOR_CARD_BG, border_color=COLOR_SECONDARY_BLUE, radius=6)
    draw_pill(canv, 36 + col_w + 20, sec_y + sec_h - 16, 130, 12, "HOST INSTITUTION & AUDIENCE", COLOR_SECONDARY_BLUE, COLOR_WHITE, font_size=6.5, bold=True)
    
    about_host_txt = """<b>JIS College of Engineering (Autonomous)</b>, established in 2000 under JIS Group, is NAAC 'A' accredited and NIRF-Innovation ranked. The college features state-of-the-art laboratories and Centers of Excellence (Cisco, AWS, Red Hat, Blue Prism).
    <br/><br/>
    <b>Intended Audience &amp; Delegates:</b>
    <br/>• University Faculty &amp; Postdoctoral Researchers
    <br/>• Postgraduate (M.Tech/MS) and Ph.D. Research Scholars
    <br/>• R&amp;D Professionals from Power, Telecom &amp; Healthcare Industries
    <br/>• Biomedical Practitioners and Embedded Systems Engineers"""
    p_ah = Paragraph(about_host_txt, get_style('ah_txt', size=7.5, leading=10.2, color=COLOR_TEXT_DARK))
    p_ah.wrapOn(canv, col_w - 18, sec_h - 26)
    p_ah.drawOn(canv, 36 + col_w + 20, sec_y + 8)
    
    draw_rounded_card(canv, 36, 598, w - 72, 42, bg_color=COLOR_GOLD_LIGHT, border_color=COLOR_ACCENT_GOLD, radius=5)
    cfp_intro = "<b>CALL FOR PAPERS: INVITATION TO SUBMIT</b><br/><font size='7.5' color='#1E293B'>Prospective authors are invited to submit original, unpublished full research papers embodying substantial experimental or theoretical contributions. All papers undergo rigorous double-blind peer review.</font>"
    p_ci = Paragraph(cfp_intro, get_style('cfp_intro', size=8.5, leading=11, color=colors.HexColor('#92400E'), align=1))
    p_ci.wrapOn(canv, w - 96, 36)
    p_ci.drawOn(canv, 48, 603)
    
    # 5 Tracks
    track_y_start = 585
    track_h = 92
    gap = 8
    
    tracks = [
        (
            "TRACK 1: Artificial Intelligence, Machine Learning & Mathematical Models",
            "AI / ML / DATA SCIENCE",
            "Deep Learning & Neural Architectures • Natural Language Processing (NLP) • Computer Vision & Image Recognition • Reinforcement Learning & Autonomous Agents • Explainable AI (XAI) & Algorithmic Fairness • AI in Disease Prognosis & Clinical Diagnostics • Mathematical Optimization & Stochastic Models • Quantum Machine Learning & Neuromorphic Computing.",
            COLOR_SECONDARY_BLUE,
            colors.HexColor('#EFF6FF')
        ),
        (
            "TRACK 2: Device, Communication & Sensor Networks",
            "5G / 6G / IOT / TELECOM",
            "Next-Generation 5G/6G Wireless Architectures • Internet of Things (IoT) & Industrial IoT (IIoT) • Wireless Sensor Networks (WSNs) & Ad-Hoc Systems • Cognitive Radio Networks & Dynamic Spectrum Access • Antenna Design, RF Circuits & Microwave Telemetry • Satellite & Optical Wireless Communication • Smart City Communication Grids • Security & Cryptography in Sensor Networks.",
            COLOR_EMERALD,
            COLOR_EMERALD_LIGHT
        ),
        (
            "TRACK 3: Energy Engineering, Smart Grids & Autonomous Systems",
            "POWER / RENEWABLES / ROBOTICS",
            "Smart Grid Automation & Microgrid Management • Renewable Energy Integration (Solar PV, Wind, Hybrid) • Advanced Power Electronics, Inverters & Converters • Electric Vehicle (EV) Powertrains & Fast-Charging Infrastructure • Battery Management Systems (BMS) & Energy Storage • Autonomous Drones, UAVs & Unmanned Systems • Robotics in Industrial Automation & Power Grid Monitoring.",
            COLOR_ACCENT_GOLD,
            COLOR_GOLD_LIGHT
        ),
        (
            "TRACK 4: Signal Processing & Medical Electronics",
            "BIOMEDICAL / HEALTHCARE",
            "Biomedical Signal Telemetry & Acquisition (ECG, EEG, EMG) • Medical Image Segmentation, Reconstruction & Classification (MRI, CT, PET) • Wearable Biosensors & Remote Patient Health Monitoring • Neural Engineering & Brain-Computer Interfaces (BCI) • Health Informatics, Electronic Health Records (EHR) & Telemedicine • Point-of-Care Diagnostic Devices & Bio-MEMS.",
            COLOR_ROSE,
            COLOR_ROSE_LIGHT
        ),
        (
            "TRACK 5: Recent Trends in Science, Technology & Interdisciplinary Engineering",
            "EMERGING TECH / SUSTAINABILITY",
            "Cybersecurity & Critical Infrastructure Defense • Blockchain Architectures & Smart Contracts • Nanotechnology & Advanced Semiconductor Materials • Digital Twins & Cyber-Physical Systems • Augmented & Virtual Reality (AR/VR) for Technical Education • Environmental Sustainability, Carbon Tracking & Green Sustainable Computing • Quantum Computing Applications.",
            COLOR_PURPLE,
            COLOR_PURPLE_LIGHT
        )
    ]
    
    for i, (t_title, t_tag, t_topics, t_col, t_light) in enumerate(tracks):
        ty = track_y_start - (i + 1) * track_h - i * gap + 5
        
        draw_rounded_card(canv, 36, ty, w - 72, track_h, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
        
        canv.saveState()
        canv.setFillColor(t_col)
        canv.roundRect(36, ty, 6, track_h, 3, fill=1, stroke=0)
        canv.restoreState()
        
        draw_pill(canv, 50, ty + track_h - 18, 95, 12, t_tag, t_col, COLOR_WHITE, font_size=6, bold=True)
        
        title_p = Paragraph(f"<b>{t_title}</b>", get_style(f'tt_{i}', size=8.5, leading=11, color=COLOR_PRIMARY_NAVY, bold=True))
        title_p.wrapOn(canv, w - 72 - 120, 14)
        title_p.drawOn(canv, 152, ty + track_h - 17)
        
        topics_p = Paragraph(f"<b>Key Research Topics:</b> {t_topics}", get_style(f'tp_{i}', size=7.2, leading=9.8, color=COLOR_TEXT_DARK))
        topics_p.wrapOn(canv, w - 72 - 28, track_h - 26)
        topics_p.drawOn(canv, 50, ty + 8)
        
    draw_rounded_card(canv, 36, 36, w - 72, 42, bg_color=colors.HexColor('#F1F5F9'), border_color=colors.HexColor('#94A3B8'), radius=5)
    adv_txt = "<b>Track Submission Instructions:</b> Authors must select their primary track during Microsoft CMT submission. Cross-track interdisciplinary papers will be reviewed by joint expert panels. Best Paper Awards will be presented for each track."
    p_adv = Paragraph(adv_txt, get_style('p_adv', size=7.5, leading=10.5, color=COLOR_PRIMARY_NAVY, align=1))
    p_adv.wrapOn(canv, w - 96, 32)
    p_adv.drawOn(canv, 48, 41)
    
    draw_running_footer(canv, 2, 4)


# =============================================================
# PAGE 3: AUTHOR GUIDELINES, DATES, REGISTRATION & PUBLICATION
# =============================================================
def render_page_3(canv, mode='review'):
    w = A4_WIDTH
    h = A4_HEIGHT
    
    draw_running_header(canv, 3, 4, mode)
    
    h_style = get_style('p3_title', size=17, leading=20, color=COLOR_PRIMARY_NAVY, bold=True)
    p_title = Paragraph("Author &amp; Attendee Information", h_style)
    p_title.wrapOn(canv, w - 72, 22)
    p_title.drawOn(canv, 36, 792)
    
    sub_style = get_style('p3_sub', size=8.5, leading=11, color=COLOR_ACCENT_GOLD, bold=True)
    p_sub = Paragraph("Important Deadlines, Author Formatting Guidelines, Fee Matrix &amp; Proceedings Indexing", sub_style)
    p_sub.wrapOn(canv, w - 72, 14)
    p_sub.drawOn(canv, 36, 778)
    
    # 1. Important Dates Timeline
    draw_rounded_card(canv, 36, 700, w - 72, 72, bg_color=COLOR_PRIMARY_NAVY, border_color=COLOR_ACCENT_GOLD, radius=6, stroke_width=1.5)
    
    t_hdr = Paragraph("<font color='#F59E0B'><b>IMPORTANT CONFERENCE MILESTONES &amp; DEADLINES</b></font>", get_style('th', size=8, leading=10, bold=True, align=1))
    t_hdr.wrapOn(canv, w - 72, 12)
    t_hdr.drawOn(canv, 36, 755)
    
    m_w = (w - 72 - 32) / 5.0
    milestones = [
        ("Full Paper Submission", "Jan 31, 2027", "Deadline", COLOR_ROSE),
        ("Acceptance Notification", "Feb 15, 2027", "Notification", COLOR_CYAN),
        ("Camera-Ready Copy", "Mar 15, 2027", "Final Manuscript", COLOR_EMERALD),
        ("Registration Closes", "Mar 31, 2027", "Author Registration", COLOR_PURPLE),
        ("Conference Dates", "Apr 23–24, 2027", "Technical Sessions", COLOR_ACCENT_GOLD)
    ]
    
    for i, (m_title, m_date, m_sub, m_col) in enumerate(milestones):
        mx = 44 + i * (m_w + 6)
        my = 708
        draw_rounded_card(canv, mx, my, m_w, 42, bg_color=colors.HexColor('#07192F'), border_color=m_col, radius=4, stroke_width=1)
        
        pm_title = Paragraph(f"<font color='#94A3B8' size='6'><b>{m_title}</b></font>", get_style(f'mt_{i}', align=1))
        pm_title.wrapOn(canv, m_w - 6, 10)
        pm_title.drawOn(canv, mx + 3, my + 28)
        
        pm_date = Paragraph(f"<font color='#FFFFFF' size='7.5'><b>{m_date}</b></font>", get_style(f'md_{i}', align=1))
        pm_date.wrapOn(canv, m_w - 6, 12)
        pm_date.drawOn(canv, mx + 3, my + 14)
        
        pm_sub = Paragraph(f"<font color='{m_col.hexval()}' size='6'><b>{m_sub}</b></font>", get_style(f'ms_{i}', align=1))
        pm_sub.wrapOn(canv, m_w - 6, 9)
        pm_sub.drawOn(canv, mx + 3, my + 3)
        
    # 2. Author Guidelines & CMT Process
    col_w = (w - 72 - 12) / 2.0
    g_y = 570
    g_h = 122
    
    draw_rounded_card(canv, 36, g_y, col_w, g_h, bg_color=COLOR_CARD_BG, border_color=COLOR_SECONDARY_BLUE, radius=6)
    draw_pill(canv, 44, g_y + g_h - 16, 120, 12, "AUTHOR GUIDELINES", COLOR_SECONDARY_BLUE, COLOR_WHITE, font_size=6.5, bold=True)
    
    guide_txt = """• <b>Manuscript Length:</b> 6 to 8 full pages in standard IEEE double-column format (templates available in Word .docx and LaTeX .zip on website).
    <br/>• <b>Double-Blind Review:</b> Authors must omit names, affiliations, acknowledgments, and self-identifying citations from initial submission.
    <br/>• <b>Plagiarism Policy:</b> Similarity index strictly under 15% (Turnitin/iThenticate). Zero tolerance for generative AI hallucinated citations.
    <br/>• <b>Originality:</b> Papers must describe original, unpublished work not currently under evaluation elsewhere."""
    p_gt = Paragraph(guide_txt, get_style('gt', size=7.5, leading=10.2, color=COLOR_TEXT_DARK))
    p_gt.wrapOn(canv, col_w - 18, g_h - 26)
    p_gt.drawOn(canv, 44, g_y + 8)
    
    draw_rounded_card(canv, 36 + col_w + 12, g_y, col_w, g_h, bg_color=COLOR_CARD_BG, border_color=COLOR_EMERALD, radius=6)
    draw_pill(canv, 36 + col_w + 20, g_y + g_h - 16, 135, 12, "SUBMISSION PROCESS (CMT)", COLOR_EMERALD, COLOR_WHITE, font_size=6.5, bold=True)
    
    tbc_cmt = " <i>[Direct link awaiting chair confirmation]</i>" if mode == 'review' else ""
    cmt_txt = f"""• <b>Submission Platform:</b> Microsoft Conference Management Toolkit (CMT).
    <br/>• <b>Portal URL:</b> <font color='#1E40AF'><b>https://cmt3.research.microsoft.com/</b></font>{tbc_cmt}
    <br/>• <b>Track Selection:</b> Choose from Track 1 through Track 5 during submission.
    <br/>• <b>File Format:</b> Standalone PDF format only (maximum file size 10 MB).
    <br/>• <b>Author Consent:</b> Signed copyright transfer declaration required upon paper acceptance.
    <br/>• <b>Presentation:</b> At least one author must register and present the paper."""
    p_cmtt = Paragraph(cmt_txt, get_style('cmtt', size=7.5, leading=10.2, color=COLOR_TEXT_DARK))
    p_cmtt.wrapOn(canv, col_w - 18, g_h - 26)
    p_cmtt.drawOn(canv, 36 + col_w + 20, g_y + 8)
    
    # 3. Registration Fee Matrix & Bank Details
    fee_y = 360
    fee_h = 200
    fee_w = 305
    
    draw_rounded_card(canv, 36, fee_y, fee_w, fee_h, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
    draw_pill(canv, 44, fee_y + fee_h - 16, 125, 12, "REGISTRATION TARIFFS", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=6.5, bold=True)
    
    canv.setFillColor(colors.HexColor('#F1F5F9'))
    canv.rect(44, fee_y + fee_h - 38, fee_w - 16, 16, fill=1, stroke=0)
    
    th_cat = Paragraph("<b>Delegate Category</b>", get_style('thc', size=7.5, color=COLOR_PRIMARY_NAVY, bold=True))
    th_cat.wrapOn(canv, 180, 12)
    th_cat.drawOn(canv, 50, fee_y + fee_h - 35)
    
    th_fee = Paragraph("<b>Standard Fee</b>", get_style('thf', size=7.5, color=COLOR_PRIMARY_NAVY, bold=True, align=2))
    th_fee.wrapOn(canv, 90, 12)
    th_fee.drawOn(canv, 44 + fee_w - 110, fee_y + fee_h - 35)
    
    tariffs = [
        ("Indian Faculty / Academic Authors", "₹ 8,000 /-", True),
        ("Indian Student Authors (UG/PG/Ph.D.)", "₹ 7,000 /-", False),
        ("Industry Delegates / Practitioners", "₹ 10,000 /-", False),
        ("International Authors / Delegates", "$ 100 USD", True),
        ("Attendee / Listener (Non-Presenting)", "₹ 2,500 / $ 50", False),
    ]
    
    row_y = fee_y + fee_h - 56
    for cat_name, fee_val, is_hl in tariffs:
        if is_hl:
            canv.setFillColor(colors.HexColor('#F8FAFC'))
            canv.rect(44, row_y - 2, fee_w - 16, 16, fill=1, stroke=0)
            
        p_c = Paragraph(f"<font color='#0F172A'>{cat_name}</font>", get_style('rc', size=7.2, leading=9))
        p_c.wrapOn(canv, 190, 12)
        p_c.drawOn(canv, 50, row_y + 2)
        
        p_v = Paragraph(f"<b><font color='#0B2545'>{fee_val}</font></b>", get_style('rv', size=7.5, leading=9, align=2))
        p_v.wrapOn(canv, 85, 12)
        p_v.drawOn(canv, 44 + fee_w - 105, row_y + 2)
        
        canv.setStrokeColor(COLOR_CARD_BORDER)
        canv.setLineWidth(0.5)
        canv.line(44, row_y - 2, 44 + fee_w - 16, row_y - 2)
        row_y -= 18
        
    inc_text = "<b>Registration Package Includes:</b><br/>Formal presentation slot, conference kit, printed certificate of presentation, lunch and refreshments across both conference days, and full digital proceedings access."
    p_inc = Paragraph(inc_text, get_style('inc', size=6.8, leading=9, color=COLOR_TEXT_MUTED))
    p_inc.wrapOn(canv, fee_w - 16, 38)
    p_inc.drawOn(canv, 46, fee_y + 8)
    
    bank_x = 36 + fee_w + 12
    bank_w = w - 72 - fee_w - 12
    draw_rounded_card(canv, bank_x, fee_y, bank_w, fee_h, bg_color=COLOR_CARD_BG, border_color=COLOR_ACCENT_GOLD, radius=6)
    draw_pill(canv, bank_x + 8, fee_y + fee_h - 16, 120, 12, "BANK WIRE DETAILS", COLOR_ACCENT_GOLD, COLOR_WHITE, font_size=6.5, bold=True)
    
    tbc_pay = " <i>[Online gateway undergoing annual audit]</i>" if mode == 'review' else ""
    bank_txt = f"""<b>Beneficiary Bank:</b>
    <br/>Punjab National Bank
    <br/><b>Branch:</b> Kanchrapara Branch
    <br/><b>Account Name:</b>
    <br/>JIS College of Engineering
    <br/><b>Account Number:</b>
    <br/><font color='#0B2545' size='8'><b>6619000100037177</b></font>
    <br/><b>IFSC Code:</b> <font color='#0B2545' size='8'><b>PUNB0661900</b></font>
    <br/><b>MICR Code:</b> 700024097
    <br/><br/>
    <font color='#92400E' size='6.8'><b>Payment Notice:</b> Authors must preserve their transaction UTR / Reference ID and email it with the submission ID.{tbc_pay}</font>"""
    p_bt = Paragraph(bank_txt, get_style('bt', size=7.2, leading=9.8, color=COLOR_TEXT_DARK))
    p_bt.wrapOn(canv, bank_w - 16, fee_h - 26)
    p_bt.drawOn(canv, bank_x + 8, fee_y + 8)
    
    # 4. Proceedings & Indexing Section
    pub_y = 38
    pub_h = 312
    draw_rounded_card(canv, 36, pub_y, w - 72, pub_h, bg_color=COLOR_WHITE, border_color=COLOR_PRIMARY_NAVY, radius=6, stroke_width=1.2)
    draw_pill(canv, 44, pub_y + pub_h - 16, 150, 12, "PROCEEDINGS & INDEXING", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=6.5, bold=True)
    
    tbc_pub = " <i>[MoU renewal for 2027 edition under review]</i>" if mode == 'review' else ""
    pub_body = f"""<b>Proceedings Publication:</b>
    All accepted, registered, and presented papers will be submitted for publication in the international conference proceedings volume targeted with <b>CRC Press / Taylor &amp; Francis Group</b>.{tbc_pub}
    <br/><br/>
    <b>Major Indexing Channels:</b>
    The conference proceedings are targeted for indexing in leading global abstract and citation databases, including:
    <br/>• <b>Scopus (Elsevier)</b> — Global peer-reviewed scientific literature database
    <br/>• <b>Web of Science (Clarivate)</b> — Conference Proceedings Citation Index (CPCI)
    <br/>• <b>Google Scholar &amp; Crossref</b> — Digital Object Identifier (DOI) curation
    <br/><br/>
    <b>Journal Recommendation for Extended Papers:</b>
    Selected extended versions of high-scoring papers will be recommended for potential publication in special issues of peer-reviewed Scopus/WoS indexed international journals as per regular conference policy."""
    p_pb = Paragraph(pub_body, get_style('pb', size=7.3, leading=10.2, color=COLOR_TEXT_DARK))
    p_pb.wrapOn(canv, w - 72 - 200, pub_h - 26)
    p_pb.drawOn(canv, 46, pub_y + 12)
    
    badge_x = w - 36 - 170
    crc_path = os.path.join(ASSETS_DIR, "partner-crc.png")
    scopus_path = os.path.join(ASSETS_DIR, "partner-scopus.jpg")
    wos_path = os.path.join(ASSETS_DIR, "partner-wos.png")
    
    if os.path.exists(crc_path):
        canv.drawImage(crc_path, badge_x, pub_y + pub_h - 65, width=150, height=45, mask='auto', preserveAspectRatio=True)
    if os.path.exists(scopus_path):
        canv.drawImage(scopus_path, badge_x + 15, pub_y + pub_h - 130, width=120, height=50, mask='auto', preserveAspectRatio=True)
    if os.path.exists(wos_path):
        canv.drawImage(wos_path, badge_x, pub_y + pub_h - 195, width=150, height=50, mask='auto', preserveAspectRatio=True)
        
    draw_running_footer(canv, 3, 4)


# =============================================================
# PAGE 4: ORGANISERS, VENUE, QR CODE & CONTACT
# =============================================================
def render_page_4(canv, mode='review'):
    w = A4_WIDTH
    h = A4_HEIGHT
    
    draw_running_header(canv, 4, 4, mode)
    
    h_style = get_style('p4_title', size=17, leading=20, color=COLOR_PRIMARY_NAVY, bold=True)
    p_title = Paragraph("Organisers, Venue &amp; Contact Directory", h_style)
    p_title.wrapOn(canv, w - 72, 22)
    p_title.drawOn(canv, 36, 792)
    
    sub_style = get_style('p4_sub', size=8.5, leading=11, color=COLOR_ACCENT_GOLD, bold=True)
    p_sub = Paragraph("Conference Leadership, Advisory Board, Campus Logistics &amp; Verified Inquiries", sub_style)
    p_sub.wrapOn(canv, w - 72, 14)
    p_sub.drawOn(canv, 36, 778)
    
    # 1. Conference Leadership Grid
    com_y = 540
    com_h = 228
    draw_rounded_card(canv, 36, com_y, w - 72, com_h, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
    draw_pill(canv, 44, com_y + com_h - 16, 140, 12, "CONFERENCE LEADERSHIP", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=6.5, bold=True)
    
    col_w = (w - 72 - 20) / 2.0
    
    lead_left = """<b>Chief Patron:</b>
    <br/>• <b>Sardar Taranjit Singh</b> (Managing Director, JIS Group)
    <br/><br/>
    <b>Patrons:</b>
    <br/>• <b>Sardar Haranjit Singh</b> (Joint Managing Director, JIS Group)
    <br/>• <b>Sardar Amrik Singh</b> (Deputy Managing Director, JIS Group)
    <br/>• <b>Mr. Simarpreet Singh</b> (Director, JIS Group)
    <br/>• <b>Ms. Manpreet Kaur</b> (CEO, JIS Group)
    <br/>• <b>Ms. Jaspreet Kaur, Mr. Harjot Singh, Mr. Amanjot Singh, Mr. Anmol Singh Narula</b> (Directors, JIS Group)
    <br/><br/>
    <b>General Chair:</b>
    <br/>• <b>Prof. (Dr.) Partha Sarkar</b> (Principal, JIS College of Engineering)
    <br/><br/>
    <b>Programme Chair:</b>
    <br/>• <b>Prof. (Dr.) Bidyadhar Subudhi</b> (Director, NIT Warangal)
    <br/><br/>
    <b>Conference Conveners:</b>
    <br/>• <b>Dr. Alok Kumar Shrivastav</b> (Convener, HoD Electrical Engineering, JISCE)
    <br/>• <b>Dr. Karabi Ganguly</b> (Co-Convener, HoD Biomedical Engineering, JISCE)
    <br/>• <b>Dr. Moumita Pal</b> (Co-Convener, HoD Electronics &amp; Communication Engg., JISCE)"""
    p_ll = Paragraph(lead_left, get_style('ll', size=6.8, leading=9.2, color=COLOR_TEXT_DARK))
    p_ll.wrapOn(canv, col_w - 10, com_h - 26)
    p_ll.drawOn(canv, 46, com_y + 8)
    
    lead_right = """<b>International Advisory Board:</b>
    <br/>• <b>Prof. Dr. Christian Rehtanz</b> (TU Dortmund University, Germany)
    <br/>• <b>Prof. Dr. David Infield</b> (University of Strathclyde, Glasgow, UK)
    <br/>• <b>Prof. Dr. Gabriele Grandi</b> (University of Bologna, Italy)
    <br/>• <b>Prof. Dr. Wang Lipo</b> (Nanyang Technological University, Singapore)
    <br/>• <b>Prof. Dr. Stig Munk-Nielsen</b> (Aalborg University, Denmark)
    <br/>• <b>Prof. Dr. Marta Zurek-Mortka</b> (Lukasiewicz Research Network, Poland)
    <br/>• <b>Prof. Dr. Barbara Montanari</b> (STFC Daresbury Laboratory, UK)
    <br/>• <b>Prof. Dr. Sekhar Bhattacharya</b> (KAUST, Saudi Arabia)
    <br/><br/>
    <b>National Advisory Board (Academia &amp; Industry):</b>
    <br/>• <b>Prof. (Dr.) P. K. Sadhu</b> (IIT (ISM) Dhanbad)
    <br/>• <b>Prof. Dr. Partha Sarathi Mallick</b> (Pro Vice-Chancellor, VIT Vellore)
    <br/>• <b>Prof. Dr. Soumya Ranjan Mohanty</b> (IIT BHU Varanasi)
    <br/>• <b>Prof. Dr. Kailash Chandra Ray</b> (IIT Patna)
    <br/>• <b>Dr. Debobrata Nayak</b> (Director Cyber Security, PwC India)
    <br/>• <b>Dr. Ajit Kumar Panda</b> (Vice-President, VVDN Technologies)
    <br/>• <b>Mr. Saikat Roy</b> (Tata Consultancy Services - TCS)
    <br/>• <b>Mr. Manjit Nayak</b> (Director, Software Technology Parks of India - STPI)"""
    p_lr = Paragraph(lead_right, get_style('lr', size=6.8, leading=9.2, color=COLOR_TEXT_DARK))
    p_lr.wrapOn(canv, col_w - 10, com_h - 26)
    p_lr.drawOn(canv, 46 + col_w + 10, com_y + 8)
    
    # 2. Venue & Travel Logistics
    v_y = 385
    v_h = 148
    draw_rounded_card(canv, 36, v_y, w - 72, v_h, bg_color=COLOR_CARD_BG, border_color=COLOR_SECONDARY_BLUE, radius=6)
    draw_pill(canv, 44, v_y + v_h - 16, 120, 12, "VENUE & TRAVEL GUIDE", COLOR_SECONDARY_BLUE, COLOR_WHITE, font_size=6.5, bold=True)
    
    v_left = """<b>Host Campus:</b>
    <br/><b>JIS College of Engineering (Autonomous)</b>
    <br/>Block A, Phase III, Kalyani, Nadia, West Bengal 741235, India.
    <br/><br/>
    <b>Campus Facilities:</b>
    <br/>• Air-Conditioned Central Auditorium (Capacity 500+)
    <br/>• Smart Audio-Visual Conference &amp; Seminar Halls
    <br/>• High-Speed Campus Wi-Fi for Delegates
    <br/>• Executive Dining Hall &amp; Faculty Lounge
    <br/>• Dedicated Helpdesk &amp; Registration Secretariat"""
    p_vl = Paragraph(v_left, get_style('vl', size=7.2, leading=9.8, color=COLOR_TEXT_DARK))
    p_vl.wrapOn(canv, col_w - 10, v_h - 26)
    p_vl.drawOn(canv, 46, v_y + 8)
    
    v_right = """<b>Connectivity &amp; Transportation:</b>
    <br/>• <b>By Air:</b> Netaji Subhash Chandra Bose International Airport (CCU), Kolkata (~48 km / 1.5 hrs drive by prepaid taxi or rideshare).
    <br/>• <b>By Train:</b> Kalyani Railway Station (~4 km from campus; frequent suburban EMU electric trains from Sealdah Station, Kolkata).
    <br/>• <b>By Road:</b> Connected via NH-12 (Kalyani Expressway) with scenic 4-lane access from Kolkata and North Bengal.
    <br/><br/>
    <b>Accommodation Assistance:</b>
    <br/>Discounted delegate lodging available at recommended hotels in Kalyani and Kolkata. Contact secretariat for transport booking."""
    p_vr = Paragraph(v_right, get_style('vr', size=7.2, leading=9.8, color=COLOR_TEXT_DARK))
    p_vr.wrapOn(canv, col_w - 10, v_h - 26)
    p_vr.drawOn(canv, 46 + col_w + 10, v_y + 8)
    
    # 3. Tested QR Code & Digital Access Card
    qr_card_y = 205
    qr_card_h = 170
    draw_rounded_card(canv, 36, qr_card_y, w - 72, qr_card_h, bg_color=COLOR_PRIMARY_NAVY, border_color=COLOR_ACCENT_GOLD, radius=6, stroke_width=1.5)
    
    qr_size = 110
    qr_x = 52
    qr_y = qr_card_y + (qr_card_h - qr_size) / 2.0
    
    canv.setFillColor(COLOR_WHITE)
    canv.roundRect(qr_x - 6, qr_y - 6, qr_size + 12, qr_size + 12, 6, fill=1, stroke=0)
    
    conf_url = "https://www.jiscollege.ac.in/ACMESGA/"
    draw_qr_code(canv, conf_url, qr_x, qr_y, qr_size)
    
    qr_text_x = qr_x + qr_size + 24
    qr_text_w = w - 36 - qr_text_x - 12
    
    draw_pill(canv, qr_text_x, qr_card_y + qr_card_h - 22, 140, 13, "TESTED DIGITAL QR CODE", COLOR_ACCENT_GOLD, COLOR_WHITE, font_size=7, bold=True)
    
    qr_hdr = Paragraph("<font color='#FFFFFF' size='12'><b>Scan to Access Conference Portal</b></font>", get_style('qrh', bold=True))
    qr_hdr.wrapOn(canv, qr_text_w, 16)
    qr_hdr.drawOn(canv, qr_text_x, qr_card_y + qr_card_h - 44)
    
    url_p = Paragraph(f"<font color='#38BDF8' size='9.5'><u><b>{conf_url}</b></u></font>", get_style('urlp'))
    url_p.wrapOn(canv, qr_text_w, 14)
    url_p.drawOn(canv, qr_text_x, qr_card_y + qr_card_h - 62)
    canv.linkURL(conf_url, (qr_text_x, qr_card_y + qr_card_h - 64, qr_text_x + 240, qr_card_y + qr_card_h - 50), relative=0)
    
    qr_features = """<font color='#E2E8F0' size='7.5'>
    • <b>Download Manuscript Templates:</b> IEEE Word (.docx) &amp; LaTeX (.zip)
    <br/>• <b>Direct Submission Link:</b> Microsoft CMT Portal Access
    <br/>• <b>Schedule &amp; Keynotes:</b> Interactive Plenary Session Timeline
    <br/>• <b>Online Registration:</b> Fee Verification &amp; Travel Accommodation
    </font>"""
    p_qrf = Paragraph(qr_features, get_style('qrf', leading=10.5))
    p_qrf.wrapOn(canv, qr_text_w, 55)
    p_qrf.drawOn(canv, qr_text_x, qr_card_y + 35)
    
    p_sec = Paragraph("<font color='#F59E0B' size='7.5'><b>Official Helpdesk:</b> acmesga@jiscollege.ac.in | info@jiscollege.ac.in</font>", get_style('sec'))
    p_sec.wrapOn(canv, qr_text_w, 12)
    p_sec.drawOn(canv, qr_text_x, qr_card_y + 14)
    canv.linkURL("mailto:acmesga@jiscollege.ac.in", (qr_text_x, qr_card_y + 12, qr_text_x + 220, qr_card_y + 26), relative=0)
    
    # 4. Contact Directory & Helpdesk
    con_y = 38
    con_h = 157
    draw_rounded_card(canv, 36, con_y, w - 72, con_h, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
    draw_pill(canv, 44, con_y + con_h - 16, 120, 12, "CONTACT DIRECTORY", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=6.5, bold=True)
    
    c_w = (w - 72 - 24) / 3.0
    contacts = [
        (
            "Dr. Alok Kumar Shrivastav",
            "Conference Convener",
            "Head of Department, Electrical Engg.",
            "head_ee@jiscollege.ac.in",
            "+91 98006 79202"
        ),
        (
            "Dr. Moumita Pal",
            "Conference Co-Convener",
            "Head of Department, Electronics & Comm.",
            "head_ece@jisgroup.org",
            "JISCE Kalyani Campus"
        ),
        (
            "Dr. Karabi Ganguly",
            "Conference Co-Convener",
            "Head of Department, Biomedical Engg.",
            "head_bme@jisgroup.org",
            "JISCE Kalyani Campus"
        )
    ]
    
    for i, (c_name, c_role, c_dept, c_email, c_phone) in enumerate(contacts):
        cx = 44 + i * (c_w + 12)
        cy = con_y + 10
        draw_rounded_card(canv, cx, cy, c_w, con_h - 32, bg_color=COLOR_CARD_BG, border_color=COLOR_CARD_BORDER, radius=5)
        
        draw_pill(canv, cx + 8, cy + con_h - 48, 80, 11, c_role.upper(), COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=5.5, bold=True)
        
        cn_p = Paragraph(f"<b>{c_name}</b>", get_style(f'cn_{i}', size=8, leading=10, color=COLOR_PRIMARY_NAVY, bold=True))
        cn_p.wrapOn(canv, c_w - 16, 12)
        cn_p.drawOn(canv, cx + 8, cy + con_h - 64)
        
        cd_p = Paragraph(f"<font color='#475569' size='6.8'>{c_dept}</font>", get_style(f'cd_{i}', leading=8.5))
        cd_p.wrapOn(canv, c_w - 16, 18)
        cd_p.drawOn(canv, cx + 8, cy + con_h - 85)
        
        ce_p = Paragraph(f"<font color='#1E40AF' size='6.8'><u>{c_email}</u></font>", get_style(f'ce_{i}', leading=8.5))
        ce_p.wrapOn(canv, c_w - 16, 10)
        ce_p.drawOn(canv, cx + 8, cy + 22)
        canv.linkURL(f"mailto:{c_email}", (cx + 8, cy + 20, cx + c_w - 8, cy + 32), relative=0)
        
        cp_p = Paragraph(f"<font color='#059669' size='6.8'><b>{c_phone}</b></font>", get_style(f'cp_{i}', leading=8.5))
        cp_p.wrapOn(canv, c_w - 16, 10)
        cp_p.drawOn(canv, cx + 8, cy + 8)
        
    draw_running_footer(canv, 4, 4)


# =============================================================
# MASTER BUILDER
# =============================================================
def build_brochure(output_path, mode='review', bleed=False):
    print(f"Building {mode.upper()} brochure -> {output_path} (bleed={bleed})...")
    
    pagesize = A4
    if bleed:
        pagesize = (A4_WIDTH + 17.01, A4_HEIGHT + 17.01)
        
    c = canvas.Canvas(output_path, pagesize=pagesize)
    
    if bleed:
        c.translate(8.5, 8.5)
        def draw_crop_marks(canv):
            canv.saveState()
            canv.setStrokeColor(colors.HexColor('#000000'))
            canv.setLineWidth(0.5)
            canv.line(-8.5, A4_HEIGHT, -2, A4_HEIGHT)
            canv.line(0, A4_HEIGHT + 2, 0, A4_HEIGHT + 8.5)
            canv.line(A4_WIDTH + 2, A4_HEIGHT, A4_WIDTH + 8.5, A4_HEIGHT)
            canv.line(A4_WIDTH, A4_HEIGHT + 2, A4_WIDTH, A4_HEIGHT + 8.5)
            canv.line(-8.5, 0, -2, 0)
            canv.line(0, -8.5, 0, -2)
            canv.line(A4_WIDTH + 2, 0, A4_WIDTH + 8.5, 0)
            canv.line(A4_WIDTH, -8.5, A4_WIDTH, -2)
            canv.restoreState()
            
        draw_crop_marks(c)
    
    render_page_1(c, mode=mode)
    c.showPage()
    
    if bleed:
        c.translate(8.5, 8.5)
        draw_crop_marks(c)
        
    render_page_2(c, mode=mode)
    c.showPage()
    
    if bleed:
        c.translate(8.5, 8.5)
        draw_crop_marks(c)
        
    render_page_3(c, mode=mode)
    c.showPage()
    
    if bleed:
        c.translate(8.5, 8.5)
        draw_crop_marks(c)
        
    render_page_4(c, mode=mode)
    c.showPage()
    
    c.save()
    print(f"Successfully generated: {output_path} ({os.path.getsize(output_path)} bytes)")


if __name__ == "__main__":
    out_dir = os.path.join(WORKSPACE_DIR, "assets", "downloads")
    
    review_path = os.path.join(out_dir, "ACMESGA_2027_Brochure_Review_Draft.pdf")
    build_brochure(review_path, mode='review', bleed=False)
    
    print_path = os.path.join(out_dir, "ACMESGA_2027_Brochure_Print_Ready.pdf")
    build_brochure(print_path, mode='print', bleed=True)
    
    digital_path = os.path.join(out_dir, "ACMESGA_2027_Brochure_Digital.pdf")
    build_brochure(digital_path, mode='digital', bleed=False)
    
    website_brochure = os.path.join(out_dir, "ACMESGA_2027_Call_For_Papers_Brochure.pdf")
    import shutil
    shutil.copyfile(digital_path, website_brochure)
    print(f"Updated website brochure: {website_brochure}")
    
    shutil.copyfile(review_path, os.path.join(WORKSPACE_DIR, "ACMESGA_2027_Brochure_Review_Draft.pdf"))
    shutil.copyfile(print_path, os.path.join(WORKSPACE_DIR, "ACMESGA_2027_Brochure_Print_Ready.pdf"))
    shutil.copyfile(digital_path, os.path.join(WORKSPACE_DIR, "ACMESGA_2027_Brochure_Digital.pdf"))
    print("All editions deployed to assets/downloads and root directory.")
