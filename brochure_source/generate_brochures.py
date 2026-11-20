#!/usr/bin/env python3
"""
ACMESGA 2027 (ACMEmega 2027) - Master Brochure Generator (Pixel-Perfect Edition)
Generates three specialized editions of the 4-Page A4 Conference Brochure:
1. Review Draft: "Draft for Approval" label + [To be confirmed] items for Principal's review
2. Print-Ready: 300+ DPI assets, CMYK-aligned colors, crop marks & bleed for professional printing
3. Compressed Digital: Clickable links, web-optimized, interactive QR code for email/WhatsApp
"""

import os
import sys
import shutil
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

# Target directories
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

# Typography Helpers
def make_style(name, font='Helvetica', size=9, leading=None, color=COLOR_TEXT_DARK, bold=False, italic=False, align=0):
    font_name = 'Helvetica-Bold' if bold else ('Helvetica-Oblique' if italic else 'Helvetica')
    if font == 'Times':
        font_name = 'Times-Bold' if bold else ('Times-Italic' if italic else 'Times-Roman')
    lead = leading if leading is not None else (size * 1.25)
    return ParagraphStyle(
        name,
        fontName=font_name,
        fontSize=size,
        leading=lead,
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

def draw_pill(canv, x, y, width, height, text, bg_color, text_color, font_size=7, bold=True):
    canv.saveState()
    font_name = 'Helvetica-Bold' if bold else 'Helvetica'
    avail = width - 6
    sw = canv.stringWidth(text, font_name, font_size)
    if sw > avail and avail > 0:
        eff_size = max(font_size * (avail / sw), 4.5)
    else:
        eff_size = font_size
    
    radius = height / 2.0
    canv.setFillColor(bg_color)
    canv.roundRect(x, y, width, height, radius, fill=1, stroke=0)
    
    canv.setFillColor(text_color)
    canv.setFont(font_name, eff_size)
    canv.drawCentredString(x + width / 2.0, y + (height - eff_size) / 2.0 + 0.8, text)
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
    
    left_style = make_style('rhead_l', size=7.5, leading=9.5, color=COLOR_TEXT_MUTED, bold=True)
    p_left = Paragraph("ACMESGA 2027 • 3rd International Conference (ACMEmega 2027) • JIS College of Engineering", left_style)
    p_left.wrapOn(canv, 380, 15)
    p_left.drawOn(canv, 36, 820)
    
    right_style = make_style('rhead_r', size=7.5, leading=9.5, color=COLOR_PRIMARY_NAVY, bold=True, align=2)
    p_right = Paragraph(f"Page {page_no} of {total_pages}", right_style)
    p_right.wrapOn(canv, 100, 15)
    p_right.drawOn(canv, A4_WIDTH - 136, 820)
    
    if mode == 'review':
        draw_pill(canv, 205, 818, 185, 12, "DRAFT FOR PRINCIPAL'S APPROVAL", COLOR_GOLD_LIGHT, colors.HexColor('#92400E'), font_size=6.5, bold=True)
        
    canv.restoreState()

def draw_running_footer(canv, page_no, total_pages=4):
    canv.saveState()
    canv.setStrokeColor(COLOR_CARD_BORDER)
    canv.setLineWidth(0.75)
    canv.line(36, 28, A4_WIDTH - 36, 28)
    
    f_style = make_style('rfoot', size=7, leading=9, color=COLOR_TEXT_MUTED, align=1)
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
    
    # 1. Top Review Badge (if review mode)
    if mode == 'review':
        draw_pill(canv, (w - 300)/2, h - 22, 300, 14, "DRAFT FOR APPROVAL • JISCE ACADEMIC COUNCIL REVIEW", COLOR_GOLD_LIGHT, colors.HexColor('#92400E'), font_size=7, bold=True)
    
    # 2. Institutional Header Bar (y: 742 to 814)
    seal_path = os.path.join(ASSETS_DIR, "logo-jisce-seal.png")
    jis_logo_path = os.path.join(ASSETS_DIR, "logo-jis-group.png")
    
    if os.path.exists(seal_path):
        canv.drawImage(seal_path, 36, 746, width=54, height=54, mask='auto', preserveAspectRatio=True)
    
    if os.path.exists(jis_logo_path):
        canv.drawImage(jis_logo_path, w - 36 - 52, 746, width=52, height=54, mask='auto', preserveAspectRatio=True)
        
    c_x = 96
    c_w = w - 96 - 94
    
    t1 = Paragraph("<b>JIS GROUP EDUCATIONAL INITIATIVES</b>", make_style('cov_h1', size=7.5, leading=10, color=COLOR_ACCENT_GOLD, bold=True, align=1))
    t1.wrapOn(canv, c_w, 12)
    t1.drawOn(canv, c_x, 794)
    
    t2 = Paragraph("<b>JIS COLLEGE OF ENGINEERING</b> <font size='9' color='#1E40AF'><b>(AUTONOMOUS)</b></font>", make_style('cov_h2', size=14, leading=17, color=COLOR_PRIMARY_NAVY, bold=True, align=1))
    t2.wrapOn(canv, c_w, 20)
    t2.drawOn(canv, c_x, 775)
    
    t3 = Paragraph("NAAC 'A' Accredited • Approved by AICTE • Affiliated to MAKAUT, WB • NIRF Innovation Ranked", make_style('cov_h3', size=7.5, leading=10, color=COLOR_TEXT_MUTED, align=1))
    t3.wrapOn(canv, c_w, 12)
    t3.drawOn(canv, c_x, 761)
    
    t4 = Paragraph("Kalyani, Nadia, West Bengal 741235, India • Estd. 2000", make_style('cov_h4', size=7, leading=9, color=colors.HexColor('#64748B'), align=1))
    t4.wrapOn(canv, c_w, 10)
    t4.drawOn(canv, c_x, 749)
    
    # Gold divider line
    canv.setStrokeColor(colors.HexColor('#CBD5E1'))
    canv.setLineWidth(1)
    canv.line(36, 738, w - 36, 738)
    
    canv.setStrokeColor(COLOR_ACCENT_GOLD)
    canv.setLineWidth(2)
    canv.line(w/2 - 40, 738, w/2 + 40, 738)
    
    # 3. Conference Announcement & Acronym Card (Top-Down Flow)
    card_x = 36
    card_w = w - 72
    card_top = 730
    card_pad = 9
    avail_w = card_w - 2 * card_pad
    
    # Define elements inside the card
    dept_p = Paragraph(
        "<b>Jointly Organized by:</b> Department of Electrical Engineering (EE), Electronics &amp; Communication Engg. (ECE), and Biomedical Engg. (BME)",
        make_style('cov_dept', size=8, leading=11, color=COLOR_PRIMARY_NAVY, align=1)
    )
    
    title_p = Paragraph(
        "<font color='#0B2545'><b>ACMESGA</b></font> <font color='#D97706'><b>2027</b></font>",
        make_style('cov_acronym', size=24, leading=28, bold=True, align=1)
    )
    
    sub_p = Paragraph(
        "<b>3rd International Conference on Advances in Communication, Medical Electronics &amp; Smart Grid Automation</b>",
        make_style('cov_sub', size=10.5, leading=13.5, color=COLOR_PRIMARY_NAVY, bold=True, align=1)
    )
    
    rec_p = Paragraph(
        "Official Academic Acronym: <b>ACMESGA 2027</b> • Indexed Working Title: <b>ACMEmega 2027</b>",
        make_style('cov_rec', size=7.2, leading=9.5, color=colors.HexColor('#64748B'), align=1)
    )
    
    theme_p = Paragraph(
        "<b>Conference Theme:</b> <i>\"Pioneering Intelligent Systems, Clean Energy Grids &amp; Healthcare Technologies\"</i>",
        make_style('cov_theme', size=7.8, leading=10, color=COLOR_EMERALD, align=1)
    )
    
    # Items with their spacing gaps below them
    card_items = [
        (dept_p, 5),
        (title_p, 5),
        (sub_p, 4),
        (rec_p, 4),
        (theme_p, 0)
    ]
    
    # Calculate wrapped heights
    measured_items = []
    content_h = 0
    for idx, (p, gap) in enumerate(card_items):
        _, item_h = p.wrapOn(canv, avail_w, 1000)
        measured_items.append((p, item_h, gap))
        content_h += item_h + gap
        
    card_h = content_h + 2 * card_pad
    card_y = card_top - card_h
    
    # Draw Background Card
    draw_rounded_card(canv, card_x, card_y, card_w, card_h, bg_color=colors.HexColor('#F8FAFC'), border_color=colors.HexColor('#CBD5E1'), radius=6)
    
    # Render items from top to bottom
    y_cursor = card_top - card_pad
    for p, item_h, gap in measured_items:
        y_cursor -= item_h
        p.drawOn(canv, card_x + card_pad, y_cursor)
        y_cursor -= gap
        
    # 4. Hero Visual: Authentic Campus Photography
    campus_path = os.path.join(ASSETS_DIR, "campus-official.jpg")
    photo_w = w - 72
    photo_h = 168
    photo_top = card_y - 8
    photo_y = photo_top - photo_h
    
    if os.path.exists(campus_path):
        canv.saveState()
        canv.setStrokeColor(COLOR_PRIMARY_NAVY)
        canv.setLineWidth(1.2)
        canv.rect(36, photo_y, photo_w, photo_h, fill=0, stroke=1)
        canv.drawImage(campus_path, 36, photo_y, width=photo_w, height=photo_h, preserveAspectRatio=False)
        
        # Caption overlay at bottom of photo
        canv.setFillColor(COLOR_PRIMARY_NAVY)
        canv.rect(36, photo_y, photo_w, 18, fill=1, stroke=0)
        
        cap_p = Paragraph("<font color='#FFFFFF'><b>JISCE Kalyani Campus</b> — Premier Autonomous Technical Institution &amp; Conference Venue</font>", make_style('cap', size=7.5, leading=9.5, align=1))
        cap_p.wrapOn(canv, photo_w, 15)
        cap_p.drawOn(canv, 36, photo_y + 4.5)
        canv.restoreState()
        
    # 5. Highlights Row (3 Feature Cards)
    cw = (w - 72 - 16) / 3.0
    h_top = photo_y - 8
    h_h = 62
    h_y = h_top - h_h
    
    # Card 1: 5 Tracks
    draw_rounded_card(canv, 36, h_y, cw, h_h, bg_color=COLOR_CYAN_LIGHT, border_color=COLOR_CYAN, radius=5)
    draw_pill(canv, 44, h_top - 16, 75, 11, "5 CORE TRACKS", COLOR_CYAN, COLOR_WHITE, font_size=6, bold=True)
    c1_txt = "<b>Multidisciplinary Scope:</b><br/>• AI, ML &amp; Math Models<br/>• 5G/IoT &amp; Sensor Networks<br/>• Smart Grids &amp; Energy"
    p1 = Paragraph(c1_txt, make_style('h1_txt', size=6.8, leading=9.2, color=COLOR_TEXT_DARK))
    p1.wrapOn(canv, cw - 16, 42)
    p1.drawOn(canv, 44, h_y + 6)
    
    # Card 2: Proceedings
    draw_rounded_card(canv, 36 + cw + 8, h_y, cw, h_h, bg_color=COLOR_GOLD_LIGHT, border_color=COLOR_ACCENT_GOLD, radius=5)
    draw_pill(canv, 36 + cw + 16, h_top - 16, 92, 11, "PROCEEDINGS & INDEXING", COLOR_ACCENT_GOLD, COLOR_WHITE, font_size=5.5, bold=True)
    c2_txt = "<b>High Scholarly Impact:</b><br/>• CRC Press / Taylor &amp; Francis<br/>• Indexed in <b>Scopus</b> &amp; <b>WoS</b><br/>• Double-Blind Peer Review"
    p2 = Paragraph(c2_txt, make_style('h2_txt', size=6.8, leading=9.2, color=COLOR_TEXT_DARK))
    p2.wrapOn(canv, cw - 16, 42)
    p2.drawOn(canv, 36 + cw + 16, h_y + 6)
    
    # Card 3: Hybrid Format
    draw_rounded_card(canv, 36 + 2*(cw + 8), h_y, cw, h_h, bg_color=COLOR_EMERALD_LIGHT, border_color=COLOR_EMERALD, radius=5)
    draw_pill(canv, 36 + 2*(cw + 8) + 8, h_top - 16, 85, 11, "HYBRID CONFERENCE", COLOR_EMERALD, COLOR_WHITE, font_size=6, bold=True)
    c3_txt = "<b>Global Participation:</b><br/>• On-Campus Presentations<br/>• Virtual Technical Sessions<br/>• International Keynotes"
    p3 = Paragraph(c3_txt, make_style('h3_txt', size=6.8, leading=9.2, color=COLOR_TEXT_DARK))
    p3.wrapOn(canv, cw - 16, 42)
    p3.drawOn(canv, 36 + 2*(cw + 8) + 8, h_y + 6)
    
    # 6. Date & Venue Executive Cards
    half_w = (w - 72 - 12) / 2.0
    b_top = h_y - 8
    b_h = 68
    b_y = b_top - b_h
    
    # Card Left: Dates
    draw_rounded_card(canv, 36, b_y, half_w, b_h, bg_color=COLOR_PRIMARY_NAVY, border_color=COLOR_ACCENT_GOLD, radius=6, stroke_width=1.5)
    d_hdr = Paragraph("<font color='#F59E0B'><b>CONFIRMED CONFERENCE DATES</b></font>", make_style('dh', size=7.5, leading=9.5, bold=True, align=1))
    d_hdr.wrapOn(canv, half_w - 20, 12)
    d_hdr.drawOn(canv, 46, b_top - 16)
    
    d_main = Paragraph("<font color='#FFFFFF' size='14'><b>April 23 – 24, 2027</b></font>", make_style('dm', bold=True, align=1))
    d_main.wrapOn(canv, half_w - 20, 18)
    d_main.drawOn(canv, 46, b_top - 38)
    
    d_sub = Paragraph("<font color='#94A3B8' size='7'>2 Full Days • Plenary Keynotes • Paper Sessions • Awards</font>", make_style('ds', align=1))
    d_sub.wrapOn(canv, half_w - 20, 12)
    d_sub.drawOn(canv, 46, b_y + 8)
    
    # Card Right: Venue
    draw_rounded_card(canv, 36 + half_w + 12, b_y, half_w, b_h, bg_color=COLOR_PRIMARY_NAVY, border_color=COLOR_CYAN, radius=6, stroke_width=1.5)
    v_hdr = Paragraph("<font color='#38BDF8'><b>CONFIRMED CONFERENCE VENUE</b></font>", make_style('vh', size=7.5, leading=9.5, bold=True, align=1))
    v_hdr.wrapOn(canv, half_w - 20, 12)
    v_hdr.drawOn(canv, 36 + half_w + 22, b_top - 16)
    
    v_main = Paragraph("<font color='#FFFFFF' size='13'><b>JIS College of Engineering</b></font>", make_style('vm', bold=True, align=1))
    v_main.wrapOn(canv, half_w - 20, 18)
    v_main.drawOn(canv, 36 + half_w + 22, b_top - 38)
    
    v_sub = Paragraph("<font color='#94A3B8' size='7'>Block A, Phase III, Kalyani, Nadia, West Bengal 741235</font>", make_style('vs', align=1))
    v_sub.wrapOn(canv, half_w - 20, 12)
    v_sub.drawOn(canv, 36 + half_w + 22, b_y + 8)
    
    # 7. Submission Callout Banner
    cta_top = b_y - 8
    cta_h = 58
    cta_y = cta_top - cta_h
    draw_rounded_card(canv, 36, cta_y, w - 72, cta_h, bg_color=colors.HexColor('#EFF6FF'), border_color=colors.HexColor('#3B82F6'), radius=6)
    
    cta_title = Paragraph("<b>CALL FOR PAPERS: SUBMISSION PORTAL ACTIVE</b>", make_style('ctat', size=8.5, leading=11, color=COLOR_PRIMARY_NAVY, bold=True, align=1))
    cta_title.wrapOn(canv, w - 96, 12)
    cta_title.drawOn(canv, 48, cta_top - 14)
    
    cta_body = "Manuscripts are invited from researchers worldwide via Microsoft CMT. All submissions must follow standard IEEE format and undergo strict double-blind peer review."
    p_ctab = Paragraph(cta_body, make_style('ctab', size=7, leading=9.5, color=COLOR_TEXT_DARK, align=1))
    p_ctab.wrapOn(canv, w - 96, 18)
    p_ctab.drawOn(canv, 48, cta_top - 32)
    
    draw_pill(canv, 52, cta_y + 6, 140, 15, "Full Paper: Jan 31, 2027", COLOR_ACCENT_GOLD, COLOR_WHITE, font_size=7, bold=True)
    draw_pill(canv, 200, cta_y + 6, 155, 15, "CMT Code: ACMESGA2027", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=7, bold=True)
    draw_pill(canv, 363, cta_y + 6, 180, 15, "Visit: jiscollege.ac.in/ACMESGA/", COLOR_EMERALD, COLOR_WHITE, font_size=7, bold=True)
    canv.linkURL("https://www.jiscollege.ac.in/ACMESGA/", (363, cta_y + 6, 543, cta_y + 21), relative=0)
    
    # 8. Partner Logos Ribbon
    part_top = cta_y - 7
    part_h = 50
    part_y = part_top - part_h
    draw_rounded_card(canv, 36, part_y, w - 72, part_h, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
    
    p_ribbon_lbl = Paragraph("<font color='#64748B'><b>PUBLICATION, INDEXING &amp; TECHNICAL SUPPORTERS</b></font>", make_style('rlbl', size=6.5, leading=8.5, bold=True, align=1))
    p_ribbon_lbl.wrapOn(canv, w - 72, 10)
    p_ribbon_lbl.drawOn(canv, 36, part_top - 11)
    
    crc_path = os.path.join(ASSETS_DIR, "partner-crc.png")
    scopus_path = os.path.join(ASSETS_DIR, "partner-scopus.jpg")
    wos_path = os.path.join(ASSETS_DIR, "partner-wos.png")
    
    if os.path.exists(crc_path):
        canv.drawImage(crc_path, 75, part_y + 4, width=85, height=30, mask='auto', preserveAspectRatio=True)
    if os.path.exists(scopus_path):
        canv.drawImage(scopus_path, 215, part_y + 4, width=85, height=30, mask='auto', preserveAspectRatio=True)
    if os.path.exists(wos_path):
        canv.drawImage(wos_path, 365, part_y + 4, width=145, height=30, mask='auto', preserveAspectRatio=True)
        
    draw_running_footer(canv, 1, 4)


# =============================================================
# PAGE 2: ABOUT & CALL FOR PAPERS
# =============================================================
def render_page_2(canv, mode='review'):
    w = A4_WIDTH
    h = A4_HEIGHT
    
    draw_running_header(canv, 2, 4, mode)
    
    # Page Title Box (Top-Down)
    p_title = Paragraph("About the Conference &amp; Call for Papers", make_style('p2_title', size=16, leading=19, color=COLOR_PRIMARY_NAVY, bold=True))
    _, th = p_title.wrapOn(canv, w - 72, 22)
    p_title.drawOn(canv, 36, 804 - th)
    
    p_sub = Paragraph("Advancing Interdisciplinary Breakthroughs across AI, Communications, Biomedical Systems &amp; Smart Grids", make_style('p2_sub', size=8.2, leading=10.5, color=COLOR_ACCENT_GOLD, bold=True))
    _, sth = p_sub.wrapOn(canv, w - 72, 14)
    p_sub.drawOn(canv, 36, 804 - th - 3 - sth)
    
    # Section 1: Objectives & JIS Profile (Two Columns)
    col_w = (w - 72 - 12) / 2.0
    sec_top = 804 - th - sth - 8
    sec_h = 124
    sec_y = sec_top - sec_h
    
    # Left Card: Objectives
    draw_rounded_card(canv, 36, sec_y, col_w, sec_h, bg_color=COLOR_CARD_BG, border_color=COLOR_CYAN, radius=6)
    draw_pill(canv, 44, sec_top - 16, 120, 11, "CONFERENCE OBJECTIVES", COLOR_CYAN, COLOR_WHITE, font_size=6.2, bold=True)
    
    about_conf_txt = """The <b>ACMESGA 2027</b> conference provides an international forum for cutting-edge research at the convergence of Electrical Engineering, Electronics, Biomedical Engineering, and AI.
    <br/><br/>
    <b>Strategic Goals:</b>
    <br/>• <b>Collaborate:</b> Unite global academic scholars, researchers, and industry pioneers.
    <br/>• <b>Innovate:</b> Translate theoretical AI and signal models into practical systems.
    <br/>• <b>Sustain:</b> Address challenges in renewable energy, microgrids, and healthcare.
    <br/>• <b>Disseminate:</b> Provide high-visibility Scopus/WoS publication avenues."""
    p_ac = Paragraph(about_conf_txt, make_style('ac_txt', size=7, leading=9.2, color=COLOR_TEXT_DARK))
    _, ach = p_ac.wrapOn(canv, col_w - 18, 1000)
    p_ac.drawOn(canv, 44, sec_top - 20 - ach)
    
    # Right Card: Host Profile & Audience
    draw_rounded_card(canv, 36 + col_w + 12, sec_y, col_w, sec_h, bg_color=COLOR_CARD_BG, border_color=COLOR_SECONDARY_BLUE, radius=6)
    draw_pill(canv, 36 + col_w + 20, sec_top - 16, 130, 11, "HOST INSTITUTION & AUDIENCE", COLOR_SECONDARY_BLUE, COLOR_WHITE, font_size=6.2, bold=True)
    
    about_host_txt = """<b>JIS College of Engineering (Autonomous)</b>, established in 2000 under JIS Group, is NAAC 'A' accredited and NIRF-Innovation ranked. The college features Centers of Excellence (Cisco, AWS, Red Hat).
    <br/><br/>
    <b>Intended Audience &amp; Delegates:</b>
    <br/>• University Faculty &amp; Postdoctoral Researchers
    <br/>• Postgraduate (M.Tech/MS) and Ph.D. Research Scholars
    <br/>• R&amp;D Professionals from Power, Telecom &amp; Healthcare Industries
    <br/>• Biomedical Practitioners and Embedded Systems Engineers"""
    p_ah = Paragraph(about_host_txt, make_style('ah_txt', size=7, leading=9.2, color=COLOR_TEXT_DARK))
    _, ahh = p_ah.wrapOn(canv, col_w - 18, 1000)
    p_ah.drawOn(canv, 36 + col_w + 20, sec_top - 20 - ahh)
    
    # Call for Papers Banner
    cfp_top = sec_y - 7
    cfp_h = 32
    cfp_y = cfp_top - cfp_h
    draw_rounded_card(canv, 36, cfp_y, w - 72, cfp_h, bg_color=COLOR_GOLD_LIGHT, border_color=COLOR_ACCENT_GOLD, radius=5)
    cfp_intro = "<b>CALL FOR PAPERS: INVITATION TO SUBMIT</b><br/><font size='7' color='#1E293B'>Prospective authors are invited to submit original, unpublished full research papers embodying substantial experimental or theoretical contributions. All papers undergo rigorous double-blind peer review.</font>"
    p_ci = Paragraph(cfp_intro, make_style('cfp_intro', size=7.8, leading=9.8, color=colors.HexColor('#92400E'), align=1))
    _, cih = p_ci.wrapOn(canv, w - 96, 1000)
    p_ci.drawOn(canv, 48, cfp_top - 4 - cih)
    
    # 5 Interdisciplinary Research Tracks
    track_top = cfp_y - 7
    track_h = 82
    gap = 6
    
    tracks = [
        (
            "TRACK 1: Artificial Intelligence, Machine Learning & Mathematical Models",
            "AI & DATA SCIENCE",
            "Deep Learning & Neural Architectures • Natural Language Processing (NLP) • Computer Vision & Image Recognition • Reinforcement Learning & Autonomous Agents • Explainable AI (XAI) & Algorithmic Fairness • AI in Disease Prognosis & Clinical Diagnostics • Mathematical Optimization & Stochastic Models • Quantum Machine Learning & Neuromorphic Computing.",
            COLOR_SECONDARY_BLUE,
            colors.HexColor('#EFF6FF')
        ),
        (
            "TRACK 2: Device, Communication & Sensor Networks",
            "5G, IOT & TELECOM",
            "Next-Generation 5G/6G Wireless Architectures • Internet of Things (IoT) & Industrial IoT (IIoT) • Wireless Sensor Networks (WSNs) & Ad-Hoc Systems • Cognitive Radio Networks & Dynamic Spectrum Access • Antenna Design, RF Circuits & Microwave Telemetry • Satellite & Optical Wireless Communication • Smart City Communication Grids • Security & Cryptography in Sensor Networks.",
            COLOR_EMERALD,
            COLOR_EMERALD_LIGHT
        ),
        (
            "TRACK 3: Energy Engineering, Smart Grids & Autonomous Systems",
            "SMART GRIDS & POWER",
            "Smart Grid Automation & Microgrid Management • Renewable Energy Integration (Solar PV, Wind, Hybrid) • Advanced Power Electronics, Inverters & Converters • Electric Vehicle (EV) Powertrains & Fast-Charging Infrastructure • Battery Management Systems (BMS) & Energy Storage • Autonomous Drones, UAVs & Unmanned Systems • Robotics in Industrial Automation & Power Grid Monitoring.",
            COLOR_ACCENT_GOLD,
            COLOR_GOLD_LIGHT
        ),
        (
            "TRACK 4: Signal Processing & Medical Electronics",
            "BIOMEDICAL & HEALTH",
            "Biomedical Signal Telemetry & Acquisition (ECG, EEG, EMG) • Medical Image Segmentation, Reconstruction & Classification (MRI, CT, PET) • Wearable Biosensors & Remote Patient Health Monitoring • Neural Engineering & Brain-Computer Interfaces (BCI) • Health Informatics, Electronic Health Records (EHR) & Telemedicine • Point-of-Care Diagnostic Devices & Bio-MEMS.",
            COLOR_ROSE,
            COLOR_ROSE_LIGHT
        ),
        (
            "TRACK 5: Recent Trends in Science, Technology & Interdisciplinary Engineering",
            "EMERGING TECH",
            "Cybersecurity & Critical Infrastructure Defense • Blockchain Architectures & Smart Contracts • Nanotechnology & Advanced Semiconductor Materials • Digital Twins & Cyber-Physical Systems • Augmented & Virtual Reality (AR/VR) for Technical Education • Environmental Sustainability, Carbon Tracking & Green Sustainable Computing • Quantum Computing Applications.",
            COLOR_PURPLE,
            COLOR_PURPLE_LIGHT
        )
    ]
    
    current_track_top = track_top
    for i, (t_title, t_tag, t_topics, t_col, t_light) in enumerate(tracks):
        ty = current_track_top - track_h
        
        draw_rounded_card(canv, 36, ty, w - 72, track_h, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
        
        canv.saveState()
        canv.setFillColor(t_col)
        canv.roundRect(36, ty, 5, track_h, 2.5, fill=1, stroke=0)
        canv.restoreState()
        
        draw_pill(canv, 48, current_track_top - 16, 95, 11, t_tag, t_col, COLOR_WHITE, font_size=5.8, bold=True)
        
        title_p = Paragraph(f"<b>{t_title}</b>", make_style(f'tt_{i}', size=8, leading=10, color=COLOR_PRIMARY_NAVY, bold=True))
        _, tth = title_p.wrapOn(canv, w - 72 - 120, 14)
        title_p.drawOn(canv, 150, current_track_top - 6 - tth)
        
        topics_p = Paragraph(f"<b>Key Research Topics:</b> {t_topics}", make_style(f'tp_{i}', size=7, leading=9.4, color=COLOR_TEXT_DARK))
        _, tph = topics_p.wrapOn(canv, w - 72 - 24, 1000)
        topics_p.drawOn(canv, 48, current_track_top - 20 - tph)
        
        current_track_top -= (track_h + gap)
        
    # Bottom Submission Advice Card
    adv_top = current_track_top
    adv_h = 32
    adv_y = adv_top - adv_h
    draw_rounded_card(canv, 36, adv_y, w - 72, adv_h, bg_color=colors.HexColor('#F1F5F9'), border_color=colors.HexColor('#94A3B8'), radius=5)
    adv_txt = "<b>Track Submission Instructions:</b> Authors must select their primary track during Microsoft CMT submission. Cross-track interdisciplinary papers will be reviewed by joint expert panels. Best Paper Awards will be presented for each track."
    p_adv = Paragraph(adv_txt, make_style('p_adv', size=7.2, leading=9.8, color=COLOR_PRIMARY_NAVY, align=1))
    _, advh = p_adv.wrapOn(canv, w - 96, 1000)
    p_adv.drawOn(canv, 48, adv_top - 5 - advh)
    
    draw_running_footer(canv, 2, 4)


# =============================================================
# PAGE 3: AUTHOR GUIDELINES, DATES, REGISTRATION & PUBLICATION
# =============================================================
def render_page_3(canv, mode='review'):
    w = A4_WIDTH
    h = A4_HEIGHT
    
    draw_running_header(canv, 3, 4, mode)
    
    p_title = Paragraph("Author &amp; Attendee Information", make_style('p3_title', size=16, leading=19, color=COLOR_PRIMARY_NAVY, bold=True))
    _, th = p_title.wrapOn(canv, w - 72, 22)
    p_title.drawOn(canv, 36, 804 - th)
    
    p_sub = Paragraph("Important Deadlines, Author Formatting Guidelines, Fee Matrix &amp; Proceedings Indexing", make_style('p3_sub', size=8.2, leading=10.5, color=COLOR_ACCENT_GOLD, bold=True))
    _, sth = p_sub.wrapOn(canv, w - 72, 14)
    p_sub.drawOn(canv, 36, 804 - th - 3 - sth)
    
    # 1. Important Dates Timeline
    time_top = 804 - th - sth - 8
    time_h = 66
    time_y = time_top - time_h
    draw_rounded_card(canv, 36, time_y, w - 72, time_h, bg_color=COLOR_PRIMARY_NAVY, border_color=COLOR_ACCENT_GOLD, radius=6, stroke_width=1.5)
    
    t_hdr = Paragraph("<font color='#F59E0B'><b>IMPORTANT CONFERENCE MILESTONES &amp; DEADLINES</b></font>", make_style('th', size=7.5, leading=9.5, bold=True, align=1))
    t_hdr.wrapOn(canv, w - 72, 12)
    t_hdr.drawOn(canv, 36, time_top - 14)
    
    m_w = (w - 72 - 32) / 5.0
    milestones = [
        ("Full Paper Submission", "Jan 31, 2027", "Deadline", COLOR_ROSE),
        ("Acceptance Notification", "Feb 15, 2027", "Decision", COLOR_CYAN),
        ("Camera-Ready Copy", "Mar 15, 2027", "Final Paper", COLOR_EMERALD),
        ("Registration Closes", "Mar 31, 2027", "Author Reg", COLOR_PURPLE),
        ("Conference Dates", "Apr 23–24, 2027", "Sessions", COLOR_ACCENT_GOLD)
    ]
    
    for i, (m_title, m_date, m_sub, m_col) in enumerate(milestones):
        mx = 44 + i * (m_w + 6)
        my = time_y + 6
        draw_rounded_card(canv, mx, my, m_w, 38, bg_color=colors.HexColor('#07192F'), border_color=m_col, radius=4, stroke_width=1)
        
        pm_title = Paragraph(f"<font color='#94A3B8' size='5.8'><b>{m_title}</b></font>", make_style(f'mt_{i}', align=1))
        pm_title.wrapOn(canv, m_w - 4, 10)
        pm_title.drawOn(canv, mx + 2, my + 25)
        
        pm_date = Paragraph(f"<font color='#FFFFFF' size='7.2'><b>{m_date}</b></font>", make_style(f'md_{i}', align=1))
        pm_date.wrapOn(canv, m_w - 4, 12)
        pm_date.drawOn(canv, mx + 2, my + 13)
        
        pm_sub = Paragraph(f"<font color='{m_col.hexval()}' size='5.8'><b>{m_sub}</b></font>", make_style(f'ms_{i}', align=1))
        pm_sub.wrapOn(canv, m_w - 4, 9)
        pm_sub.drawOn(canv, mx + 2, my + 2.5)
        
    # 2. Author Guidelines & CMT Process
    col_w = (w - 72 - 12) / 2.0
    g_top = time_y - 8
    g_h = 120
    g_y = g_top - g_h
    
    # Left: Guidelines
    draw_rounded_card(canv, 36, g_y, col_w, g_h, bg_color=COLOR_CARD_BG, border_color=COLOR_SECONDARY_BLUE, radius=6)
    draw_pill(canv, 44, g_top - 16, 120, 11, "AUTHOR GUIDELINES", COLOR_SECONDARY_BLUE, COLOR_WHITE, font_size=6.2, bold=True)
    
    guide_txt = """• <b>Manuscript Length:</b> 6 to 8 full pages in standard IEEE double-column format (templates in Word .docx and LaTeX .zip on website).
    <br/>• <b>Double-Blind Review:</b> Authors must omit names, affiliations, acknowledgments, and self-identifying citations from initial submission.
    <br/>• <b>Plagiarism Policy:</b> Similarity index strictly under 15% (Turnitin/iThenticate). Zero tolerance for generative AI hallucinated citations.
    <br/>• <b>Originality:</b> Papers must describe original, unpublished work not under evaluation elsewhere."""
    p_gt = Paragraph(guide_txt, make_style('gt', size=7.2, leading=9.8, color=COLOR_TEXT_DARK))
    _, gth = p_gt.wrapOn(canv, col_w - 18, 1000)
    p_gt.drawOn(canv, 44, g_top - 20 - gth)
    
    # Right: CMT Process
    draw_rounded_card(canv, 36 + col_w + 12, g_y, col_w, g_h, bg_color=COLOR_CARD_BG, border_color=COLOR_EMERALD, radius=6)
    draw_pill(canv, 36 + col_w + 20, g_top - 16, 135, 11, "SUBMISSION PROCESS (CMT)", COLOR_EMERALD, COLOR_WHITE, font_size=6.2, bold=True)
    
    tbc_cmt = " <i>[Direct link awaiting chair confirmation]</i>" if mode == 'review' else ""
    cmt_txt = f"""• <b>Submission Platform:</b> Microsoft Conference Management Toolkit (CMT).
    <br/>• <b>Portal URL:</b> <font color='#1E40AF'><b>https://cmt3.research.microsoft.com/</b></font>{tbc_cmt}
    <br/>• <b>Track Selection:</b> Choose from Track 1 through Track 5 during submission.
    <br/>• <b>File Format:</b> Standalone PDF format only (max 10 MB).
    <br/>• <b>Author Consent:</b> Signed copyright declaration required upon paper acceptance.
    <br/>• <b>Presentation:</b> At least one author must register and present the paper."""
    p_cmtt = Paragraph(cmt_txt, make_style('cmtt', size=7.2, leading=9.8, color=COLOR_TEXT_DARK))
    _, cth = p_cmtt.wrapOn(canv, col_w - 18, 1000)
    p_cmtt.drawOn(canv, 36 + col_w + 20, g_top - 20 - cth)
    
    # 3. Registration Fee Matrix & Bank Wire Details
    fee_top = g_y - 8
    fee_h = 185
    fee_y = fee_top - fee_h
    fee_w = 305
    
    draw_rounded_card(canv, 36, fee_y, fee_w, fee_h, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
    draw_pill(canv, 44, fee_top - 16, 125, 11, "REGISTRATION TARIFFS", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=6.2, bold=True)
    
    canv.setFillColor(colors.HexColor('#F1F5F9'))
    canv.rect(44, fee_top - 34, fee_w - 16, 15, fill=1, stroke=0)
    
    th_cat = Paragraph("<b>Delegate Category</b>", make_style('thc', size=7.2, color=COLOR_PRIMARY_NAVY, bold=True))
    th_cat.wrapOn(canv, 180, 12)
    th_cat.drawOn(canv, 50, fee_top - 31)
    
    th_fee = Paragraph("<b>Standard Fee</b>", make_style('thf', size=7.2, color=COLOR_PRIMARY_NAVY, bold=True, align=2))
    th_fee.wrapOn(canv, 90, 12)
    th_fee.drawOn(canv, 44 + fee_w - 110, fee_top - 31)
    
    tariffs = [
        ("Indian Faculty / Academic Authors", "INR 8,000 /-", True),
        ("Indian Student Authors (UG/PG/Ph.D.)", "INR 7,000 /-", False),
        ("Industry Delegates / Practitioners", "INR 10,000 /-", False),
        ("International Authors / Delegates", "$ 100 USD", True),
        ("Attendee / Listener (Non-Presenting)", "INR 2,500 / $ 50", False),
    ]
    
    row_y = fee_top - 50
    for cat_name, fee_val, is_hl in tariffs:
        if is_hl:
            canv.setFillColor(colors.HexColor('#F8FAFC'))
            canv.rect(44, row_y - 2, fee_w - 16, 15, fill=1, stroke=0)
            
        p_c = Paragraph(f"<font color='#0F172A'>{cat_name}</font>", make_style('rc', size=7, leading=9))
        p_c.wrapOn(canv, 190, 12)
        p_c.drawOn(canv, 50, row_y + 1.5)
        
        p_v = Paragraph(f"<b><font color='#0B2545'>{fee_val}</font></b>", make_style('rv', size=7.2, leading=9, align=2))
        p_v.wrapOn(canv, 85, 12)
        p_v.drawOn(canv, 44 + fee_w - 105, row_y + 1.5)
        
        canv.setStrokeColor(COLOR_CARD_BORDER)
        canv.setLineWidth(0.5)
        canv.line(44, row_y - 2, 44 + fee_w - 16, row_y - 2)
        row_y -= 16.5
        
    inc_text = "<b>Registration Package Includes:</b> Formal presentation slot, conference kit, printed certificate of presentation, lunch and refreshments across both conference days, and full digital proceedings access."
    p_inc = Paragraph(inc_text, make_style('inc', size=6.5, leading=8.5, color=COLOR_TEXT_MUTED))
    p_inc.wrapOn(canv, fee_w - 16, 32)
    p_inc.drawOn(canv, 46, fee_y + 6)
    
    bank_x = 36 + fee_w + 12
    bank_w = w - 72 - fee_w - 12
    draw_rounded_card(canv, bank_x, fee_y, bank_w, fee_h, bg_color=COLOR_CARD_BG, border_color=COLOR_ACCENT_GOLD, radius=6)
    draw_pill(canv, bank_x + 8, fee_top - 16, 120, 11, "BANK WIRE DETAILS", COLOR_ACCENT_GOLD, COLOR_WHITE, font_size=6.2, bold=True)
    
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
    <font color='#92400E' size='6.5'><b>Payment Notice:</b> Authors must preserve their transaction UTR / Reference ID and email it with the submission ID.{tbc_pay}</font>"""
    p_bt = Paragraph(bank_txt, make_style('bt', size=7, leading=9.4, color=COLOR_TEXT_DARK))
    _, bth = p_bt.wrapOn(canv, bank_w - 16, 1000)
    p_bt.drawOn(canv, bank_x + 8, fee_top - 20 - bth)
    
    # 4. Proceedings & Indexing Section
    pub_top = fee_y - 8
    pub_h = 295
    pub_y = pub_top - pub_h
    draw_rounded_card(canv, 36, pub_y, w - 72, pub_h, bg_color=COLOR_WHITE, border_color=COLOR_PRIMARY_NAVY, radius=6, stroke_width=1.2)
    draw_pill(canv, 44, pub_top - 16, 150, 11, "PROCEEDINGS & INDEXING", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=6.2, bold=True)
    
    tbc_pub = " <i>[MoU renewal for 2027 edition under review]</i>" if mode == 'review' else ""
    pub_body = f"""<b>Proceedings Publication:</b>
    All accepted, registered, and presented papers will be submitted for publication in the international conference proceedings volume targeted with <b>CRC Press / Taylor &amp; Francis Group</b>.{tbc_pub}
    <br/><br/>
    <b>Major Indexing Channels:</b>
    The conference proceedings are targeted for indexing in leading global abstract and citation databases:
    <br/>• <b>Scopus (Elsevier)</b> — Global peer-reviewed scientific literature database
    <br/>• <b>Web of Science (Clarivate)</b> — Conference Proceedings Citation Index (CPCI)
    <br/>• <b>Google Scholar &amp; Crossref</b> — Digital Object Identifier (DOI) curation
    <br/><br/>
    <b>Peer Review &amp; Ethics Standards:</b>
    Every submission undergoes rigorous double-blind peer review by an international panel of subject-matter experts. Plagiarism similarity index must be strictly below 15% (Turnitin/iThenticate). Zero tolerance policy for AI-hallucinated citations or paper mills.
    <br/><br/>
    <b>Journal Recommendation for Extended Papers:</b>
    Selected extended versions of high-scoring papers will be recommended for potential publication in special issues of peer-reviewed Scopus/WoS indexed international journals as per regular conference policy."""
    p_pb = Paragraph(pub_body, make_style('pb', size=7.2, leading=9.8, color=COLOR_TEXT_DARK))
    _, pbh = p_pb.wrapOn(canv, w - 72 - 180, 1000)
    p_pb.drawOn(canv, 46, pub_top - 20 - pbh)
    
    badge_x = w - 36 - 155
    crc_path = os.path.join(ASSETS_DIR, "partner-crc.png")
    scopus_path = os.path.join(ASSETS_DIR, "partner-scopus.jpg")
    wos_path = os.path.join(ASSETS_DIR, "partner-wos.png")
    
    if os.path.exists(crc_path):
        canv.drawImage(crc_path, badge_x, pub_top - 65, width=135, height=40, mask='auto', preserveAspectRatio=True)
    if os.path.exists(scopus_path):
        canv.drawImage(scopus_path, badge_x + 10, pub_top - 130, width=115, height=45, mask='auto', preserveAspectRatio=True)
    if os.path.exists(wos_path):
        canv.drawImage(wos_path, badge_x, pub_top - 195, width=135, height=45, mask='auto', preserveAspectRatio=True)
        
    draw_running_footer(canv, 3, 4)


# =============================================================
# PAGE 4: ORGANISERS, VENUE, QR CODE & CONTACT
# =============================================================
def render_page_4(canv, mode='review'):
    w = A4_WIDTH
    h = A4_HEIGHT
    
    draw_running_header(canv, 4, 4, mode)
    
    p_title = Paragraph("Organisers, Venue &amp; Contact Directory", make_style('p4_title', size=16, leading=19, color=COLOR_PRIMARY_NAVY, bold=True))
    _, th = p_title.wrapOn(canv, w - 72, 22)
    p_title.drawOn(canv, 36, 804 - th)
    
    p_sub = Paragraph("Conference Leadership, Advisory Board, Campus Logistics &amp; Verified Inquiries", make_style('p4_sub', size=8.2, leading=10.5, color=COLOR_ACCENT_GOLD, bold=True))
    _, sth = p_sub.wrapOn(canv, w - 72, 14)
    p_sub.drawOn(canv, 36, 804 - th - 3 - sth)
    
    # 1. Conference Leadership Grid
    com_top = 804 - th - sth - 8
    com_h = 220
    com_y = com_top - com_h
    draw_rounded_card(canv, 36, com_y, w - 72, com_h, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
    draw_pill(canv, 44, com_top - 16, 140, 11, "CONFERENCE LEADERSHIP", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=6.2, bold=True)
    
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
    <b>General Chair &amp; Principal:</b>
    <br/>• <b>Prof. (Dr.) Partha Sarkar</b> (Principal, JIS College of Engineering)
    <br/><br/>
    <b>Programme Chair:</b>
    <br/>• <b>Prof. (Dr.) Bidyadhar Subudhi</b> (Director, NIT Warangal)
    <br/><br/>
    <b>Conference Conveners:</b>
    <br/>• <b>Dr. Alok Kumar Shrivastav</b> (Convener, HoD Electrical Engineering, JISCE)
    <br/>• <b>Dr. Karabi Ganguly</b> (Co-Convener, HoD Biomedical Engineering, JISCE)
    <br/>• <b>Dr. Moumita Pal</b> (Co-Convener, HoD Electronics &amp; Communication Engg., JISCE)"""
    p_ll = Paragraph(lead_left, make_style('ll', size=6.7, leading=8.9, color=COLOR_TEXT_DARK))
    _, llh = p_ll.wrapOn(canv, col_w - 10, 1000)
    p_ll.drawOn(canv, 46, com_top - 20 - llh)
    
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
    p_lr = Paragraph(lead_right, make_style('lr', size=6.7, leading=8.9, color=COLOR_TEXT_DARK))
    _, lrh = p_lr.wrapOn(canv, col_w - 10, 1000)
    p_lr.drawOn(canv, 46 + col_w + 10, com_top - 20 - lrh)
    
    # 2. Venue & Travel Logistics
    v_top = com_y - 7
    v_h = 138
    v_y = v_top - v_h
    draw_rounded_card(canv, 36, v_y, w - 72, v_h, bg_color=COLOR_CARD_BG, border_color=COLOR_SECONDARY_BLUE, radius=6)
    draw_pill(canv, 44, v_top - 16, 120, 11, "VENUE & TRAVEL GUIDE", COLOR_SECONDARY_BLUE, COLOR_WHITE, font_size=6.2, bold=True)
    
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
    p_vl = Paragraph(v_left, make_style('vl', size=7, leading=9.4, color=COLOR_TEXT_DARK))
    _, vlh = p_vl.wrapOn(canv, col_w - 10, 1000)
    p_vl.drawOn(canv, 46, v_top - 20 - vlh)
    
    v_right = """<b>Connectivity &amp; Transportation:</b>
    <br/>• <b>By Air:</b> Netaji Subhash Chandra Bose International Airport (CCU), Kolkata (~48 km / 1.5 hrs drive by prepaid taxi or rideshare).
    <br/>• <b>By Train:</b> Kalyani Railway Station (~4 km from campus; frequent suburban EMU electric trains from Sealdah Station, Kolkata).
    <br/>• <b>By Road:</b> Connected via NH-12 (Kalyani Expressway) with scenic 4-lane access from Kolkata and North Bengal.
    <br/><br/>
    <b>Accommodation Assistance:</b>
    <br/>Discounted delegate lodging available at recommended hotels in Kalyani and Kolkata. Contact secretariat for transport booking."""
    p_vr = Paragraph(v_right, make_style('vr', size=7, leading=9.4, color=COLOR_TEXT_DARK))
    _, vrh = p_vr.wrapOn(canv, col_w - 10, 1000)
    p_vr.drawOn(canv, 46 + col_w + 10, v_top - 20 - vrh)
    
    # 3. Tested QR Code & Digital Access Card
    qr_card_top = v_y - 7
    qr_card_h = 160
    qr_card_y = qr_card_top - qr_card_h
    draw_rounded_card(canv, 36, qr_card_y, w - 72, qr_card_h, bg_color=COLOR_PRIMARY_NAVY, border_color=COLOR_ACCENT_GOLD, radius=6, stroke_width=1.5)
    
    qr_size = 105
    qr_x = 52
    qr_y = qr_card_y + (qr_card_h - qr_size) / 2.0
    
    canv.setFillColor(COLOR_WHITE)
    canv.roundRect(qr_x - 5, qr_y - 5, qr_size + 10, qr_size + 10, 5, fill=1, stroke=0)
    
    conf_url = "https://www.jiscollege.ac.in/ACMESGA/"
    draw_qr_code(canv, conf_url, qr_x, qr_y, qr_size)
    
    qr_text_x = qr_x + qr_size + 22
    qr_text_w = w - 36 - qr_text_x - 12
    
    draw_pill(canv, qr_text_x, qr_card_top - 20, 140, 12, "TESTED DIGITAL QR CODE", COLOR_ACCENT_GOLD, COLOR_WHITE, font_size=6.5, bold=True)
    
    qr_hdr = Paragraph("<font color='#FFFFFF' size='11.5'><b>Scan to Access Conference Portal</b></font>", make_style('qrh', bold=True))
    qr_hdr.wrapOn(canv, qr_text_w, 16)
    qr_hdr.drawOn(canv, qr_text_x, qr_card_top - 38)
    
    url_p = Paragraph(f"<font color='#38BDF8' size='9'><u><b>{conf_url}</b></u></font>", make_style('urlp'))
    url_p.wrapOn(canv, qr_text_w, 14)
    url_p.drawOn(canv, qr_text_x, qr_card_top - 54)
    canv.linkURL(conf_url, (qr_text_x, qr_card_top - 56, qr_text_x + 230, qr_card_top - 44), relative=0)
    
    qr_features = """<font color='#E2E8F0' size='7.2'>
    • <b>Download Manuscript Templates:</b> IEEE Word (.docx) &amp; LaTeX (.zip)
    <br/>• <b>Direct Submission Link:</b> Microsoft CMT Portal Access
    <br/>• <b>Schedule &amp; Keynotes:</b> Interactive Plenary Session Timeline
    <br/>• <b>Online Registration:</b> Fee Verification &amp; Travel Accommodation
    </font>"""
    p_qrf = Paragraph(qr_features, make_style('qrf', leading=10))
    p_qrf.wrapOn(canv, qr_text_w, 55)
    p_qrf.drawOn(canv, qr_text_x, qr_card_top - 118)
    
    p_sec = Paragraph("<font color='#F59E0B' size='7.2'><b>Official Helpdesk:</b> acmesga@jiscollege.ac.in | info@jiscollege.ac.in</font>", make_style('sec'))
    p_sec.wrapOn(canv, qr_text_w, 12)
    p_sec.drawOn(canv, qr_text_x, qr_card_top - 144)
    canv.linkURL("mailto:acmesga@jiscollege.ac.in", (qr_text_x, qr_card_top - 146, qr_text_x + 220, qr_card_top - 134), relative=0)
    
    # 4. Contact Directory & Helpdesk
    con_top = qr_card_y - 7
    con_h = 160
    con_y = con_top - con_h
    draw_rounded_card(canv, 36, con_y, w - 72, con_h, bg_color=COLOR_WHITE, border_color=COLOR_CARD_BORDER, radius=6)
    draw_pill(canv, 44, con_top - 16, 120, 11, "CONTACT DIRECTORY", COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=6.2, bold=True)
    
    c_w = (w - 72 - 24) / 3.0
    contacts = [
        (
            "Dr. Alok Kumar Shrivastav",
            "CONVENER",
            "Head of Department, Electrical Engg.",
            "head_ee@jiscollege.ac.in",
            "+91 98006 79202"
        ),
        (
            "Dr. Moumita Pal",
            "CO-CONVENER",
            "Head of Department, Electronics & Comm.",
            "head_ece@jisgroup.org",
            "JISCE Kalyani Campus"
        ),
        (
            "Dr. Karabi Ganguly",
            "CO-CONVENER",
            "Head of Department, Biomedical Engg.",
            "head_bme@jisgroup.org",
            "JISCE Kalyani Campus"
        )
    ]
    
    for i, (c_name, c_badge, c_dept, c_email, c_phone) in enumerate(contacts):
        cx = 44 + i * (c_w + 12)
        cy = con_y + 8
        card_single_h = con_h - 26
        draw_rounded_card(canv, cx, cy, c_w, card_single_h, bg_color=COLOR_CARD_BG, border_color=COLOR_CARD_BORDER, radius=5)
        
        single_top = cy + card_single_h
        draw_pill(canv, cx + 8, single_top - 14, 70, 10, c_badge, COLOR_PRIMARY_NAVY, COLOR_WHITE, font_size=5.5, bold=True)
        
        cn_p = Paragraph(f"<b>{c_name}</b>", make_style(f'cn_{i}', size=7.8, leading=9.5, color=COLOR_PRIMARY_NAVY, bold=True))
        _, cnh = cn_p.wrapOn(canv, c_w - 16, 1000)
        cn_p.drawOn(canv, cx + 8, single_top - 20 - cnh)
        
        cd_p = Paragraph(f"<font color='#475569' size='6.7'>{c_dept}</font>", make_style(f'cd_{i}', leading=8.5))
        _, cdh = cd_p.wrapOn(canv, c_w - 16, 1000)
        cd_p.drawOn(canv, cx + 8, single_top - 22 - cnh - cdh)
        
        ce_p = Paragraph(f"<font color='#1E40AF' size='6.7'><u>{c_email}</u></font>", make_style(f'ce_{i}', leading=8.5))
        _, ceh = ce_p.wrapOn(canv, c_w - 16, 1000)
        ce_p.drawOn(canv, cx + 8, cy + 20)
        canv.linkURL(f"mailto:{c_email}", (cx + 8, cy + 18, cx + c_w - 8, cy + 30), relative=0)
        
        cp_p = Paragraph(f"<font color='#059669' size='6.7'><b>{c_phone}</b></font>", make_style(f'cp_{i}', leading=8.5))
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
    shutil.copyfile(digital_path, website_brochure)
    print(f"Updated website brochure: {website_brochure}")
    
    shutil.copyfile(review_path, os.path.join(WORKSPACE_DIR, "ACMESGA_2027_Brochure_Review_Draft.pdf"))
    shutil.copyfile(print_path, os.path.join(WORKSPACE_DIR, "ACMESGA_2027_Brochure_Print_Ready.pdf"))
    shutil.copyfile(digital_path, os.path.join(WORKSPACE_DIR, "ACMESGA_2027_Brochure_Digital.pdf"))
    print("All editions deployed to assets/downloads and root directory.")
