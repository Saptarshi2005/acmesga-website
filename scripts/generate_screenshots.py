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

# Topbar
draw.rectangle([(0, 0), (d_w, 36)], fill="#07192f")
f_small = get_font(12, bold=False)
draw.text((40, 10), "JIS Group Educational Initiatives   |   Autonomous Institution   |   NAAC 'A' Accredited", fill="#cbd5e1", font=f_small)
draw.text((d_w - 240, 10), "Official College Portal ↗   |   Kalyani Campus", fill="#fbbf24", font=f_small)

# Header
draw.rectangle([(0, 36), (d_w, 116)], fill="#ffffff")
draw.line([(0, 116), (d_w, 116)], fill="#e2e8f0", width=1)

# Brand Crest Box
draw.rounded_rectangle([(40, 48), (92, 104)], radius=8, fill="#0b2545")
draw.polygon([(66, 54), (82, 80), (50, 80)], fill="#d97706")
f_brand = get_font(24, bold=True)
draw.text((105, 50), "ACMESGA", fill="#0b2545", font=f_brand)
draw.text((230, 50), "2K27", fill="#d97706", font=f_brand)
f_sub = get_font(11, bold=True)
draw.text((105, 80), "JIS COLLEGE OF ENGINEERING   •   APRIL 23–24, 2027", fill="#64748b", font=f_sub)

# Nav Links
nav_items = ["Home", "About", "Call for Papers", "Important Dates", "Submission & Fees", "Programme", "Committee", "Downloads"]
f_nav = get_font(14, bold=True)
nx = 520
for item in nav_items:
    if item == "Home":
        draw.rounded_rectangle([(nx - 8, 62), (nx + 58, 92)], radius=6, fill="#f0f4ff")
        draw.text((nx, 68), item, fill="#1d4ed8", font=f_nav)
        draw.line([(nx, 92), (nx + 46, 92)], fill="#1d4ed8", width=2)
        nx += 75
    else:
        draw.text((nx, 68), item, fill="#1e293b", font=f_nav)
        nx += len(item) * 8 + 38

# Header CTA
draw.rounded_rectangle([(d_w - 180, 58), (d_w - 40, 96)], radius=6, fill="#0b2545")
draw.text((d_w - 162, 68), "Submit via CMT", fill="#ffffff", font=get_font(13, bold=True))

# Announcements Bar
draw.rectangle([(0, 117), (d_w, 150)], fill="#eff6ff")
draw.line([(0, 150), (d_w, 150)], fill="#dbeafe", width=1)
draw.rounded_rectangle([(40, 123), (125, 143)], radius=4, fill="#1d4ed8")
draw.text((48, 126), "LATEST ALERT", fill="#ffffff", font=get_font(10, bold=True))
draw.text((140, 126), "Call for Papers is officially Open for ACMESGA 2K27. Full paper submission cutoff: January 31, 2027.", fill="#0f172a", font=get_font(12, bold=False))

# Hero Banner
draw.rectangle([(0, 151), (d_w, 620)], fill="#0b2545")
draw.ellipse([(d_w - 400, 160), (d_w + 100, 600)], fill="#133e87")
draw.ellipse([(800, 300), (1200, 700)], fill="#07192f")

# Hero Tag
draw.rounded_rectangle([(40, 190), (360, 222)], radius=16, fill="#1e3a8a", outline="#3b82f6", width=1)
draw.text((55, 198), "★  3rd INTERNATIONAL EDITION • HYBRID MODE", fill="#fbbf24", font=get_font(11, bold=True))

# Hero Title
f_hero_h1 = get_font(38, bold=True)
draw.text((40, 240), "Advances in Communication,", fill="#ffffff", font=f_hero_h1)
draw.text((40, 290), "Medical Electronics &", fill="#ffffff", font=f_hero_h1)
draw.text((40, 340), "Smart Grid Automation", fill="#f59e0b", font=f_hero_h1)

f_hero_p = get_font(15, bold=False)
draw.text((40, 410), "An International Conference uniting global researchers, engineers, and healthcare pioneers", fill="#e2e8f0", font=f_hero_p)
draw.text((40, 435), "to advance AI-driven solutions for sustainable electrical, biomedical, and communication systems.", fill="#cbd5e1", font=f_hero_p)

# Hero Meta
draw.line([(40, 475), (800, 475)], fill="#334155", width=1)
f_meta = get_font(13, bold=True)
draw.text((40, 490), "📅  Dates: April 23–24, 2027", fill="#ffffff", font=f_meta)
draw.text((280, 490), "📍  Venue: JISCE Kalyani, West Bengal", fill="#ffffff", font=f_meta)
draw.text((590, 490), "🏛️  Depts: EE, ECE & BME", fill="#ffffff", font=f_meta)
draw.line([(40, 520), (800, 520)], fill="#334155", width=1)

# Hero Action Buttons
draw.rounded_rectangle([(40, 545), (200, 590)], radius=8, fill="#d97706")
draw.text((55, 558), "Submit Paper (CMT)", fill="#ffffff", font=get_font(14, bold=True))
draw.rounded_rectangle([(215, 545), (395, 590)], radius=8, outline="#ffffff", width=2)
draw.text((230, 558), "Explore Research Tracks", fill="#ffffff", font=get_font(14, bold=True))

# Hero Right Card: Countdown Box
draw.rounded_rectangle([(870, 200), (1380, 570)], radius=16, fill="#ffffff", outline="#e2e8f0", width=2)
draw.text((1030, 230), "Conference Countdown", fill="#0b2545", font=get_font(20, bold=True))
draw.text((1060, 260), "Convenes in Kalyani in:", fill="#64748b", font=get_font(12, bold=False))

# Countdown Units
c_x = 905
c_labels = [("154", "Days"), ("14", "Hours"), ("32", "Minutes"), ("45", "Seconds")]
for num, lbl in c_labels:
    draw.rounded_rectangle([(c_x, 290), (c_x + 105, 365)], radius=8, fill="#f8fafc", outline="#cbd5e1", width=1)
    draw.text((c_x + 30, 305), num, fill="#0b2545", font=get_font(24, bold=True))
    draw.text((c_x + 35, 342), lbl, fill="#64748b", font=get_font(10, bold=True))
    c_x += 118

# Active Milestone Strip in Card
draw.rounded_rectangle([(905, 385), (1345, 455)], radius=8, fill="#fffbeb", outline="#fef3c7", width=1)
draw.text((925, 398), "ACTIVE MILESTONE", fill="#b45309", font=get_font(10, bold=True))
draw.text((925, 418), "Full Paper Deadline: January 31, 2027", fill="#0b2545", font=get_font(15, bold=True))
draw.rounded_rectangle([(1230, 408), (1330, 435)], radius=12, fill="#059669")
draw.text((1245, 414), "ACCEPTING", fill="#ffffff", font=get_font(10, bold=True))

# Card Buttons
draw.rounded_rectangle([(905, 480), (1110, 525)], radius=8, outline="#cbd5e1", width=1)
draw.text((930, 495), "📄 2027 Brochure", fill="#0b2545", font=get_font(13, bold=True))
draw.rounded_rectangle([(1130, 480), (1345, 525)], radius=8, fill="#0b2545")
draw.text((1155, 495), "📅 Add to Calendar", fill="#ffffff", font=get_font(13, bold=True))

# Stats Strip
draw.rectangle([(0, 621), (d_w, 715)], fill="#ffffff")
draw.line([(0, 715), (d_w, 715)], fill="#e2e8f0", width=1)

stats = [
    ("5", "Interdisciplinary Tracks"),
    ("25+", "Global Advisory Universities"),
    ("100%", "Double-Blind Peer Review"),
    ("2", "Successful Past Editions (2K24/2K26)")
]
sx = 100
for val, desc in stats:
    draw.text((sx, 638), val, fill="#0b2545", font=get_font(30, bold=True))
    draw.text((sx, 678), desc, fill="#64748b", font=get_font(12, bold=True))
    draw.line([(sx + 260, 640), (sx + 260, 695)], fill="#e2e8f0", width=1)
    sx += 320

# 3 Track Preview Cards Below
draw.text((40, 745), "CONFERENCE SCOPE", fill="#d97706", font=get_font(11, bold=True))
draw.text((40, 765), "Featured Research Tracks", fill="#0b2545", font=get_font(24, bold=True))

tx = 40
tracks_mock = [
    ("TRACK 01", "AI, Machine Learning & Mathematical Models", "Deep Learning, NLP, Computer Vision, Explainable AI, Quantum Computing, Healthcare AI.", "#1d4ed8"),
    ("TRACK 02", "Device, Communication & Sensor Networks", "5G/6G Networks, IoT Architectures, Wireless Sensors, Antenna Design, Smart Cities.", "#d97706"),
    ("TRACK 03", "Energy Engineering & Smart Grids", "Smart Microgrids, Renewable Integration, Power Electronics, EV Infrastructure, Robotics.", "#059669")
]

for tnum, ttitle, tdesc, col in tracks_mock:
    draw.rounded_rectangle([(tx, 810), (tx + 430, 930)], radius=12, fill="#ffffff", outline="#e2e8f0", width=1)
    draw.rectangle([(tx, 810), (tx + 430, 815)], fill=col)
    draw.text((tx + 20, 825), tnum, fill=col, font=get_font(12, bold=True))
    draw.text((tx + 20, 845), ttitle, fill="#0b2545", font=get_font(14, bold=True))
    draw.text((tx + 20, 875), tdesc[:65] + "...", fill="#64748b", font=get_font(11, bold=False))
    draw.text((tx + 20, 902), "View Full Track Topics →", fill="#1d4ed8", font=get_font(11, bold=True))
    tx += 465

desktop_path = "assets/images/screenshots/desktop-preview.png"
d_img.save(desktop_path, "PNG")
print(f"Generated {desktop_path}")


# 2. Mobile Preview (414 x 896 - iPhone Viewport)
m_w, m_h = 414, 896
m_img = Image.new("RGB", (m_w, m_h), "#f8fafc")
m_draw = ImageDraw.Draw(m_img)

# Mobile Topbar
m_draw.rectangle([(0, 0), (m_w, 28)], fill="#07192f")
m_draw.text((15, 7), "JISCE Kalyani • NAAC 'A' Autonomous", fill="#cbd5e1", font=get_font(10, bold=False))
m_draw.text((m_w - 95, 7), "Portal ↗", fill="#fbbf24", font=get_font(10, bold=True))

# Mobile Header
m_draw.rectangle([(0, 28), (m_w, 90)], fill="#ffffff")
m_draw.line([(0, 90), (m_w, 90)], fill="#e2e8f0", width=1)

# Brand
m_draw.rounded_rectangle([(15, 36), (55, 82)], radius=6, fill="#0b2545")
m_draw.polygon([(35, 42), (48, 64), (22, 64)], fill="#d97706")
m_draw.text((65, 38), "ACMESGA 2K27", fill="#0b2545", font=get_font(18, bold=True))
m_draw.text((65, 62), "JIS COLLEGE OF ENGINEERING", fill="#64748b", font=get_font(8.5, bold=True))

# Hamburger
m_draw.rectangle([(m_w - 45, 46), (m_w - 18, 49)], fill="#0b2545")
m_draw.rectangle([(m_w - 45, 56), (m_w - 18, 59)], fill="#0b2545")
m_draw.rectangle([(m_w - 45, 66), (m_w - 18, 69)], fill="#0b2545")

# Mobile Alert
m_draw.rectangle([(0, 91), (m_w, 125)], fill="#eff6ff")
m_draw.line([(0, 125), (m_w, 125)], fill="#dbeafe", width=1)
m_draw.rounded_rectangle([(15, 98), (68, 118)], radius=4, fill="#1d4ed8")
m_draw.text((22, 101), "ALERT", fill="#ffffff", font=get_font(8.5, bold=True))
m_draw.text((76, 102), "CFP Open: Full paper deadline Jan 31, 2027", fill="#0f172a", font=get_font(10, bold=False))

# Mobile Hero
m_draw.rectangle([(0, 126), (m_w, 540)], fill="#0b2545")
m_draw.rounded_rectangle([(15, 142), (280, 168)], radius=12, fill="#1e3a8a", outline="#3b82f6", width=1)
m_draw.text((25, 148), "★  3rd INTL EDITION • HYBRID MODE", fill="#fbbf24", font=get_font(9, bold=True))

m_draw.text((15, 185), "Advances in Communication,", fill="#ffffff", font=get_font(20, bold=True))
m_draw.text((15, 212), "Medical Electronics &", fill="#ffffff", font=get_font(20, bold=True))
m_draw.text((15, 239), "Smart Grid Automation", fill="#f59e0b", font=get_font(20, bold=True))

m_draw.text((15, 280), "International Conference hosted by JIS College", fill="#cbd5e1", font=get_font(11, bold=False))
m_draw.text((15, 298), "of Engineering, Kalyani, West Bengal.", fill="#cbd5e1", font=get_font(11, bold=False))

# Mobile Countdown Box
m_draw.rounded_rectangle([(15, 330), (m_w - 15, 465)], radius=12, fill="#ffffff")
m_draw.text((130, 342), "Conference Countdown", fill="#0b2545", font=get_font(13, bold=True))

mc_x = 30
for num, lbl in [("154", "Days"), ("14", "Hrs"), ("32", "Min"), ("45", "Sec")]:
    m_draw.rounded_rectangle([(mc_x, 368), (mc_x + 72, 420)], radius=6, fill="#f8fafc", outline="#cbd5e1", width=1)
    m_draw.text((mc_x + 20, 376), num, fill="#0b2545", font=get_font(16, bold=True))
    m_draw.text((mc_x + 24, 400), lbl, fill="#64748b", font=get_font(8.5, bold=True))
    mc_x += 84

m_draw.text((45, 438), "Full Paper Deadline: January 31, 2027", fill="#b45309", font=get_font(11, bold=True))

# Mobile Action Buttons
m_draw.rounded_rectangle([(15, 480), (m_w - 15, 520)], radius=8, fill="#d97706")
m_draw.text((130, 492), "Submit Paper (CMT)", fill="#ffffff", font=get_font(13, bold=True))

# Mobile Stats
m_draw.rectangle([(0, 541), (m_w, 615)], fill="#ffffff")
m_draw.line([(0, 615), (m_w, 615)], fill="#e2e8f0", width=1)
m_draw.text((40, 555), "5 Tracks", fill="#0b2545", font=get_font(16, bold=True))
m_draw.text((30, 580), "Interdisciplinary", fill="#64748b", font=get_font(9, bold=False))

m_draw.line([(140, 550), (140, 605)], fill="#e2e8f0", width=1)
m_draw.text((170, 555), "100%", fill="#0b2545", font=get_font(16, bold=True))
m_draw.text((160, 580), "Double-Blind", fill="#64748b", font=get_font(9, bold=False))

m_draw.line([(270, 550), (270, 605)], fill="#e2e8f0", width=1)
m_draw.text((300, 555), "Scopus", fill="#0b2545", font=get_font(16, bold=True))
m_draw.text((295, 580), "Channel Ready", fill="#64748b", font=get_font(9, bold=False))

# Mobile Track Card
m_draw.text((15, 635), "RESEARCH TRACKS", fill="#d97706", font=get_font(9.5, bold=True))
m_draw.text((15, 652), "Track 01: AI & ML", fill="#0b2545", font=get_font(16, bold=True))
m_draw.rounded_rectangle([(15, 680), (m_w - 15, 780)], radius=10, fill="#ffffff", outline="#e2e8f0", width=1)
m_draw.text((28, 695), "AI, Machine Learning & Math Models", fill="#0b2545", font=get_font(13, bold=True))
m_draw.text((28, 720), "Deep Learning, NLP, Computer Vision, XAI, Healthcare AI.", fill="#64748b", font=get_font(10, bold=False))
m_draw.text((28, 750), "Explore 7 subtopics →", fill="#1d4ed8", font=get_font(11, bold=True))

# Mobile Footer Bar
m_draw.rectangle([(0, 810), (m_w, m_h)], fill="#07192f")
m_draw.text((15, 830), "ACMESGA 2K27 • JIS College of Engineering", fill="#cbd5e1", font=get_font(10, bold=True))
m_draw.text((15, 850), "Kalyani, Nadia, West Bengal - 741235, India", fill="#94a3b8", font=get_font(9, bold=False))
m_draw.text((15, 870), "acmesga.jisce@jisgroup.org", fill="#fbbf24", font=get_font(9, bold=False))

mobile_path = "assets/images/screenshots/mobile-preview.png"
m_img.save(mobile_path, "PNG")
print(f"Generated {mobile_path}")
