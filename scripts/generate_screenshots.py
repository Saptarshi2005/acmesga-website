#!/usr/bin/env python3
"""
Generate High-Fidelity Visual Preview Screenshots for ACMESGA 2K27 Website:
1. assets/images/screenshots/desktop-preview.png (1440x960 Desktop Viewport)
2. assets/images/screenshots/mobile-preview.png  (414x896 Mobile Viewport)
"""

import os
from PIL import Image, ImageDraw, ImageFont

os.makedirs("assets/images/screenshots", exist_ok=True)

def get_font(size, bold=False):
    font_paths = [
        "/System/Library/Fonts/SFProText-Bold.otf" if bold else "/System/Library/Fonts/SFProText-Regular.otf",
        "/System/Library/Fonts/Helvetica.ttc",
        "/Library/Fonts/Arial Bold.ttf" if bold else "/Library/Fonts/Arial.ttf"
    ]
    for p in font_paths:
        if os.path.exists(p):
            try:
                return ImageFont.truetype(p, size)
            except Exception:
                continue
    return ImageFont.load_default()

# 1. Desktop Preview (1440 x 960)
d_w, d_h = 1440, 960
d_img = Image.new("RGB", (d_w, d_h), "#f8fafc")
draw = ImageDraw.Draw(d_img)

# Institutional Topbar (0 - 36px)
draw.rectangle([(0, 0), (d_w, 36)], fill="#07192f")
f_small = get_font(12, bold=False)
draw.text((40, 10), "JIS Group Educational Initiatives   |   Autonomous Institution   |   NAAC 'A' Accredited   |   NIRF Ranked", fill="#cbd5e1", font=f_small)
draw.text((d_w - 300, 10), "Official College Portal ↗   |   🔒 Admin Portal", fill="#fbbf24", font=f_small)

# Header Tier 1: Identity & Action Bar (36 - 104px)
draw.rectangle([(0, 36), (d_w, 104)], fill="#ffffff")
draw.line([(0, 104), (d_w, 104)], fill="#e2e8f0", width=1)

# Brand Lockup (Left)
if os.path.exists("assets/images/logo-jisce.png"):
    logo = Image.open("assets/images/logo-jisce.png").convert("RGBA")
    l_w = int(logo.width * (46 / logo.height))
    logo = logo.resize((l_w, 46), Image.Resampling.LANCZOS)
    d_img.paste(logo, (40, 48), logo)
    div_x = 40 + l_w + 18
else:
    div_x = 310

# Hairline Divider
draw.line([(div_x, 50), (div_x, 90)], fill="#cbd5e1", width=2)

# Conference Title
f_brand = get_font(22, bold=True)
title_x = div_x + 16
draw.text((title_x, 48), "ACMESGA", fill="#0b2545", font=f_brand)
draw.text((title_x + 118, 48), "2K27", fill="#d97706", font=f_brand)
f_sub = get_font(11, bold=False)
draw.text((title_x, 74), "3rd International Conference • April 23–24, 2027", fill="#475569", font=f_sub)

# Tier 1 Actions (Right)
# Accessibility buttons pill
draw.rounded_rectangle([(d_w - 380, 52), (d_w - 200, 88)], radius=18, fill="#f1f5f9", outline="#cbd5e1")
draw.text((d_w - 365, 62), "Contrast", fill="#475569", font=get_font(11, bold=True))
draw.text((d_w - 295, 62), "A-   A   A+", fill="#1e293b", font=get_font(11, bold=True))

# Submit Paper CTA
draw.rounded_rectangle([(d_w - 180, 50), (d_w - 40, 90)], radius=8, fill="#1d4ed8")
draw.text((d_w - 162, 60), "Submit Paper →", fill="#ffffff", font=get_font(13, bold=True))

# Header Tier 2: Dedicated Navigation Row (104 - 150px)
draw.rectangle([(0, 104), (d_w, 150)], fill="#f8fafc")
draw.line([(0, 150), (d_w, 150)], fill="#e2e8f0", width=1)

nav_items = ["Home", "About", "Call for Papers", "Important Dates", "Submissions", "Registration", "Programme", "Committee", "Venue & Contact", "Downloads", "Archive"]
f_nav = get_font(13, bold=True)
nx = 40
for item in nav_items:
    if item == "Home":
        draw.rounded_rectangle([(nx - 4, 110), (nx + 54, 144)], radius=4, fill="#ffffff")
        draw.text((nx + 6, 118), item, fill="#1d4ed8", font=f_nav)
        draw.line([(nx - 4, 144), (nx + 54, 144)], fill="#1d4ed8", width=3)
        nx += 74
    else:
        draw.text((nx, 118), item, fill="#334155", font=f_nav)
        nx += len(item) * 8 + 34

# Announcements Bar (150 - 186px)
draw.rectangle([(0, 151), (d_w, 186)], fill="#eff6ff")
draw.line([(0, 186), (d_w, 186)], fill="#dbeafe", width=1)
draw.rounded_rectangle([(40, 158), (145, 178)], radius=4, fill="#1d4ed8")
draw.text((48, 162), "LATEST ALERT", fill="#ffffff", font=get_font(10, bold=True))
draw.text((160, 162), "Call for Papers is officially Open for ACMESGA 2K27. Full paper submission cutoff: January 31, 2027.", fill="#0f172a", font=get_font(12, bold=False))

# Hero Banner (187 - 640px)
draw.rectangle([(0, 187), (d_w, 640)], fill="#0b2545")
draw.ellipse([(d_w - 400, 200), (d_w + 100, 640)], fill="#133e87")
draw.ellipse([(800, 340), (1200, 720)], fill="#07192f")

# Edition Pill
draw.rounded_rectangle([(40, 220), (380, 252)], radius=16, fill="#1e3a5f", outline="#d97706")
draw.text((54, 228), "★ 3rd International Edition • Hybrid In-Person & Virtual", fill="#fbbf24", font=get_font(12, bold=True))

# Main Title
f_hero_title = get_font(38, bold=True)
draw.text((40, 275), "Advances in Communication,", fill="#ffffff", font=f_hero_title)
draw.text((40, 325), "Medical Electronics &", fill="#ffffff", font=f_hero_title)
draw.text((40, 375), "Smart Grid Automation", fill="#fbbf24", font=f_hero_title)

# Hero Subtitle
f_hero_sub = get_font(15, bold=False)
draw.text((40, 440), "Uniting global researchers, engineers, and healthcare pioneers to advance AI-driven solutions", fill="#cbd5e1", font=f_hero_sub)
draw.text((40, 465), "for sustainable electrical, biomedical, and communication systems.", fill="#cbd5e1", font=f_hero_sub)

# Hero Action Buttons
draw.rounded_rectangle([(40, 510), (220, 560)], radius=8, fill="#d97706")
draw.text((68, 524), "Submit Paper →", fill="#ffffff", font=get_font(15, bold=True))

draw.rounded_rectangle([(235, 510), (410, 560)], radius=8, fill=None, outline="#ffffff", width=2)
draw.text((258, 524), "Download CFP PDF", fill="#ffffff", font=get_font(14, bold=True))

# Hero Stats Grid (Right side card)
draw.rounded_rectangle([(d_w - 460, 220), (d_w - 40, 600)], radius=16, fill="#ffffff")
draw.text((d_w - 430, 245), "CONFERENCE MILESTONES", fill="#d97706", font=get_font(12, bold=True))
draw.text((d_w - 430, 270), "Key Target Dates", fill="#0b2545", font=get_font(20, bold=True))

dates = [
    ("Paper Submission Deadline", "January 31, 2027", "#1d4ed8"),
    ("Acceptance Notification", "March 15, 2027", "#059669"),
    ("Camera-Ready Due", "March 31, 2027", "#d97706"),
    ("Conference Opening", "April 23–24, 2027", "#0b2545")
]
dy = 320
for title, dt, col in dates:
    draw.ellipse([(d_w - 430, dy + 4), (d_w - 418, dy + 16)], fill=col)
    draw.text((d_w - 405, dy), title, fill="#475569", font=get_font(12, bold=False))
    draw.text((d_w - 405, dy + 20), dt, fill="#0f172a", font=get_font(14, bold=True))
    draw.line([(d_w - 430, dy + 48), (d_w - 70, dy + 48)], fill="#f1f5f9", width=1)
    dy += 62

# Section: Research Tracks Preview (640 - 960px)
draw.rectangle([(0, 640), (d_w, 960)], fill="#f8fafc")
draw.text((d_w // 2 - 120, 675), "CALL FOR PAPERS", fill="#d97706", font=get_font(12, bold=True))
draw.text((d_w // 2 - 200, 700), "Five Core Technical Tracks", fill="#0b2545", font=get_font(26, bold=True))

tracks = [
    ("Track 1: Smart Grid & Clean Energy", "Renewable Integration, Microgrids, AI Power Dispatch", "#059669"),
    ("Track 2: Medical Electronics & Bio-AI", "Point-of-Care Devices, Bio-Sensors, Neural Interfaces", "#1d4ed8"),
    ("Track 3: Optical & Wireless Networks", "5G/6G Architecture, Terahertz, Photonic Sensing", "#d97706"),
    ("Track 4: Industrial Automation & Robotics", "Cyber-Physical Systems, Edge AI, SCADA Security", "#7c3aed")
]
tx = 40
for trk, desc, col in tracks:
    draw.rounded_rectangle([(tx, 760), (tx + 325, 920)], radius=12, fill="#ffffff", outline="#e2e8f0")
    draw.rounded_rectangle([(tx, 760), (tx + 325, 766)], radius=0, fill=col)
    draw.text((tx + 20, 785), trk, fill="#0b2545", font=get_font(14, bold=True))
    draw.text((tx + 20, 825), desc, fill="#64748b", font=get_font(12, bold=False))
    draw.text((tx + 20, 880), "Explore Track Scope →", fill=col, font=get_font(12, bold=True))
    tx += 345

d_img.save("assets/images/screenshots/desktop-preview.png")
print("  ✓ Saved assets/images/screenshots/desktop-preview.png")

# 2. Mobile Preview (414 x 896)
m_w, m_h = 414, 896
m_img = Image.new("RGB", (m_w, m_h), "#f8fafc")
m_draw = ImageDraw.Draw(m_img)

# Mobile Topbar (0 - 28px)
m_draw.rectangle([(0, 0), (m_w, 28)], fill="#07192f")
m_draw.text((15, 7), "JISCE • Autonomous • NAAC 'A'", fill="#cbd5e1", font=get_font(10, bold=False))
m_draw.text((m_w - 110, 7), "Admin Portal ↗", fill="#fbbf24", font=get_font(10, bold=False))

# Mobile Header Bar (28 - 88px)
m_draw.rectangle([(0, 28), (m_w, 88)], fill="#ffffff")
m_draw.line([(0, 88), (m_w, 88)], fill="#e2e8f0", width=1)

# Mobile Brand Lockup
if os.path.exists("assets/images/logo-jisce.png"):
    m_logo = Image.open("assets/images/logo-jisce.png").convert("RGBA")
    m_l_w = int(m_logo.width * (34 / m_logo.height))
    m_logo = m_logo.resize((m_l_w, 34), Image.Resampling.LANCZOS)
    m_img.paste(m_logo, (15, 42), m_logo)
    m_title_x = 15 + m_l_w + 10
else:
    m_title_x = 56

m_draw.text((m_title_x, 42), "ACMESGA", fill="#0b2545", font=get_font(16, bold=True))
m_draw.text((m_title_x + 88, 42), "2K27", fill="#d97706", font=get_font(16, bold=True))
m_draw.text((m_title_x, 62), "3rd Int. Conference", fill="#64748b", font=get_font(10, bold=False))

# Hamburger Button (Right)
m_draw.rounded_rectangle([(m_w - 52, 38), (m_w - 12, 78)], radius=6, fill="#f1f5f9", outline="#cbd5e1")
# Three lines
m_draw.line([(m_w - 42, 50), (m_w - 22, 50)], fill="#0b2545", width=2)
m_draw.line([(m_w - 42, 58), (m_w - 22, 58)], fill="#0b2545", width=2)
m_draw.line([(m_w - 42, 66), (m_w - 22, 66)], fill="#0b2545", width=2)

# Mobile Alert Bar (88 - 124px)
m_draw.rectangle([(0, 89), (m_w, 124)], fill="#eff6ff")
m_draw.line([(0, 124), (m_w, 124)], fill="#dbeafe", width=1)
m_draw.rounded_rectangle([(15, 96), (82, 116)], radius=4, fill="#1d4ed8")
m_draw.text((22, 100), "ALERT", fill="#ffffff", font=get_font(9, bold=True))
m_draw.text((92, 100), "Call for Papers Active • 5 Tracks Open", fill="#0f172a", font=get_font(10, bold=False))

# Mobile Hero (125 - 540px)
m_draw.rectangle([(0, 125), (m_w, 540)], fill="#0b2545")
m_draw.rounded_rectangle([(15, 145), (280, 172)], radius=12, fill="#1e3a5f", outline="#d97706")
m_draw.text((25, 152), "★ 3rd International Edition • Hybrid", fill="#fbbf24", font=get_font(10, bold=True))

m_draw.text((15, 190), "Advances in", fill="#ffffff", font=get_font(24, bold=True))
m_draw.text((15, 222), "Communication,", fill="#ffffff", font=get_font(24, bold=True))
m_draw.text((15, 254), "Medical Electronics &", fill="#ffffff", font=get_font(24, bold=True))
m_draw.text((15, 286), "Smart Grid Automation", fill="#fbbf24", font=get_font(24, bold=True))

m_draw.text((15, 335), "April 23–24, 2027 • Kalyani Campus, WB", fill="#cbd5e1", font=get_font(12, bold=False))

m_draw.rounded_rectangle([(15, 375), (m_w - 15, 420)], radius=8, fill="#d97706")
m_draw.text((m_w // 2 - 60, 390), "Submit Paper →", fill="#ffffff", font=get_font(14, bold=True))

m_draw.rounded_rectangle([(15, 432), (m_w - 15, 475)], radius=8, fill=None, outline="#ffffff", width=1)
m_draw.text((m_w // 2 - 75, 446), "Download CFP Brochure", fill="#ffffff", font=get_font(13, bold=True))

# Mobile Milestone Card
m_draw.rounded_rectangle([(15, 500), (m_w - 15, 870)], radius=12, fill="#ffffff", outline="#e2e8f0")
m_draw.text((30, 520), "KEY DATES", fill="#d97706", font=get_font(11, bold=True))
m_draw.text((30, 540), "Conference Milestones", fill="#0b2545", font=get_font(18, bold=True))

m_dates = [
    ("Paper Submission Cutoff", "January 31, 2027"),
    ("Review Verdict Notification", "March 15, 2027"),
    ("Camera-Ready Submission", "March 31, 2027"),
    ("Registration Closure", "April 10, 2027"),
    ("Inaugural & Sessions", "April 23–24, 2027")
]
my = 580
for t, d in m_dates:
    m_draw.ellipse([(30, my + 4), (40, my + 14)], fill="#1d4ed8")
    m_draw.text((50, my), t, fill="#475569", font=get_font(11, bold=False))
    m_draw.text((50, my + 16), d, fill="#0f172a", font=get_font(13, bold=True))
    m_draw.line([(30, my + 42), (m_w - 30, my + 42)], fill="#f1f5f9", width=1)
    my += 52

m_img.save("assets/images/screenshots/mobile-preview.png")
print("  ✓ Saved assets/images/screenshots/mobile-preview.png")
