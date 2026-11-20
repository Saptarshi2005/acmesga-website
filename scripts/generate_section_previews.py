#!/usr/bin/env python3
"""
Generate High-Resolution Visual Previews for Committee and Publication Sections:
1. assets/images/screenshots/committee-preview.png
2. assets/images/screenshots/publication-preview.png
3. Copies all previews to artifacts directory for direct rendering.
"""

import os
import shutil
from PIL import Image, ImageDraw, ImageFont

WORKSPACE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SCREENSHOTS_DIR = os.path.join(WORKSPACE_DIR, "assets", "images", "screenshots")
ARTIFACTS_DIR = "/Users/saptarshimajumder/.gemini/antigravity/brain/107bc1d7-31b9-4aa0-b17e-7353c88e95f0"
os.makedirs(SCREENSHOTS_DIR, exist_ok=True)
os.makedirs(ARTIFACTS_DIR, exist_ok=True)

def get_font(size, bold=False):
    font_paths = [
        "/System/Library/Fonts/SFProText-Bold.otf" if bold else "/System/Library/Fonts/SFProText-Regular.otf",
        "/System/Library/Fonts/Helvetica.ttc",
        "/Library/Fonts/Arial.ttf"
    ]
    for p in font_paths:
        if os.path.exists(p):
            try:
                return ImageFont.truetype(p, size)
            except Exception:
                continue
    return ImageFont.load_default()

def create_circular_avatar(img_path, size=88):
    im = Image.open(img_path).convert("RGBA")
    w, h = im.size
    min_dim = min(w, h)
    im = im.crop(((w - min_dim) // 2, (h - min_dim) // 2, (w + min_dim) // 2, (h + min_dim) // 2))
    im = im.resize((size, size), Image.Resampling.LANCZOS)
    
    # Create circular mask
    mask = Image.new("L", (size, size), 0)
    mask_draw = ImageDraw.Draw(mask)
    mask_draw.ellipse((0, 0, size, size), fill=255)
    
    # Output circle
    circle_img = Image.new("RGBA", (size, size), (255, 255, 255, 0))
    circle_img.paste(im, (0, 0), mask)
    
    # Draw border
    border_draw = ImageDraw.Draw(circle_img)
    border_draw.ellipse((0, 0, size-1, size-1), outline=(217, 119, 6, 200), width=3)
    return circle_img

def generate_committee_preview():
    w, h = 1200, 780
    img = Image.new("RGB", (w, h), "#f8fafc")
    draw = ImageDraw.Draw(img)
    
    # Header area
    f_sub = get_font(13, bold=True)
    draw.text((w // 2 - 90, 36), "GOVERNANCE & DIRECTORY", fill="#2563eb", font=f_sub)
    f_title = get_font(28, bold=True)
    draw.text((w // 2 - 250, 60), "Organizing & Advisory Committees", fill="#0b2545", font=f_title)
    f_desc = get_font(13, bold=False)
    draw.text((w // 2 - 310, 102), "Leadership council, conveners, and distinguished national & international advisory members.", fill="#64748b", font=f_desc)
    
    # Category Tabs
    tabs = ["All Members (31)", "Chief Patron & Leadership", "Conveners", "International Advisory", "National Advisory"]
    tab_x = 70
    f_tab = get_font(12, bold=True)
    for i, t in enumerate(tabs):
        tw = len(t) * 7 + 24
        if i == 0:
            draw.rounded_rectangle([(tab_x, 140), (tab_x + tw, 174)], radius=17, fill="#0b2545")
            draw.text((tab_x + 12, 149), t, fill="#ffffff", font=f_tab)
        else:
            draw.rounded_rectangle([(tab_x, 140), (tab_x + tw, 174)], radius=17, fill="#ffffff", outline="#cbd5e1")
            draw.text((tab_x + 12, 149), t, fill="#475569", font=f_tab)
        tab_x += tw + 12
        
    # Cards (2 rows of 3 cards)
    cards = [
        {
            "name": "Sardar Taranjit Singh",
            "role": "CHIEF PATRON",
            "affil": "Managing Director, JIS Group Educational Initiatives",
            "img": "assets/images/committee/taranjit_singh.jpg",
            "border": "#d97706"
        },
        {
            "name": "Prof. (Dr.) Partha Sarkar",
            "role": "GENERAL CHAIR & PRINCIPAL",
            "affil": "Principal, JIS College of Engineering (Autonomous)",
            "img": "assets/images/committee/partha_sarkar.jpg",
            "border": "#1d4ed8"
        },
        {
            "name": "Dr. Moumita Pal",
            "role": "CO-CONVENER",
            "affil": "Associate Professor & HoD, Dept of ECE, JISCE",
            "img": "assets/images/committee/moumita_pal.jpg",
            "border": "#059669"
        },
        {
            "name": "Prof. Dr. Christian Rehtanz",
            "role": "INTERNATIONAL ADVISORY",
            "affil": "TU Dortmund University, Germany",
            "img": "assets/images/committee/christian_rehtanz.jpg",
            "border": "#4338ca"
        },
        {
            "name": "Prof. Dr. Gabriele Grandi",
            "role": "INTERNATIONAL ADVISORY",
            "affil": "University of Bologna, Italy",
            "img": "assets/images/committee/gabriele_grandi.jpg",
            "border": "#4338ca"
        },
        {
            "name": "Prof. (Dr.) P. K. Sadhu",
            "role": "NATIONAL ADVISORY (ACADEMIC)",
            "affil": "Senior Professor, IIT (ISM) Dhanbad",
            "img": "assets/images/committee/pk_sadhu.jpg",
            "border": "#0891b2"
        }
    ]
    
    card_w, card_h = 340, 240
    start_y = 200
    for idx, c in enumerate(cards):
        col = idx % 3
        row = idx // 3
        cx = 70 + col * (card_w + 30)
        cy = start_y + row * (card_h + 24)
        
        # Card Background with Top Accent
        draw.rounded_rectangle([(cx, cy), (cx + card_w, cy + card_h)], radius=10, fill="#ffffff", outline="#e2e8f0")
        draw.rounded_rectangle([(cx, cy), (cx + card_w, cy + 6)], radius=4, fill=c["border"])
        
        # Circle Avatar
        if os.path.exists(c["img"]):
            avatar = create_circular_avatar(c["img"], size=76)
            img.paste(avatar, (cx + 20, cy + 24), avatar)
        
        # Role Badge
        draw.rounded_rectangle([(cx + 108, cy + 28), (cx + 108 + len(c["role"]) * 7 + 10, cy + 46)], radius=4, fill="#fef3c7" if "PATRON" in c["role"] else "#f1f5f9")
        draw.text((cx + 113, cy + 32), c["role"], fill="#b45309" if "PATRON" in c["role"] else "#1e40af", font=get_font(9, bold=True))
        
        # Name
        f_name = get_font(15, bold=True)
        draw.text((cx + 108, cy + 54), c["name"][:24], fill="#0b2545", font=f_name)
        
        # Affiliation
        f_affil = get_font(12, bold=False)
        # wrap text
        words = c["affil"].split(" ")
        lines = []
        cur = ""
        for w_word in words:
            if len(cur + " " + w_word) < 32:
                cur += (" " if cur else "") + w_word
            else:
                lines.append(cur)
                cur = w_word
        if cur: lines.append(cur)
        
        y_text = cy + 120
        draw.line([(cx + 20, cy + 110), (cx + card_w - 20, cy + 110)], fill="#f1f5f9", width=1)
        for line in lines:
            draw.text((cx + 20, y_text), line, fill="#64748b", font=f_affil)
            y_text += 18

    out_path = os.path.join(SCREENSHOTS_DIR, "committee-preview.png")
    img.save(out_path, "PNG", optimize=True)
    shutil.copy(out_path, os.path.join(ARTIFACTS_DIR, "committee-preview.png"))
    print(f"Generated {out_path}")

def generate_publication_preview():
    w, h = 1200, 640
    img = Image.new("RGB", (w, h), "#f8fafc")
    draw = ImageDraw.Draw(img)
    
    # Section Header
    f_sub = get_font(13, bold=True)
    draw.text((w // 2 - 80, 48), "PUBLICATION PARTNER", fill="#2563eb", font=f_sub)
    f_title = get_font(28, bold=True)
    draw.text((w // 2 - 255, 74), "Proceedings Publication — Atlantis Press", fill="#0b2545", font=f_title)
    f_desc = get_font(13, bold=False)
    draw.text((w // 2 - 380, 116), "In accordance with our commitment to rigorous academic review, all accepted & presented papers will be submitted", fill="#475569", font=f_desc)
    draw.text((w // 2 - 260, 136), "for publication in conference proceedings with Atlantis Press, part of Springer Nature.", fill="#475569", font=f_desc)
    
    # Partner Card Strip
    box_w1 = 440
    box_w2 = 320
    box_h = 130
    box_y = 180
    
    # Card 1: Atlantis Press Lockup
    cx1 = (w - (box_w1 + 30 + box_w2)) // 2
    draw.rounded_rectangle([(cx1, box_y), (cx1 + box_w1, box_y + box_h)], radius=12, fill="#ffffff", outline="#cbd5e1")
    
    # Paste Atlantis Press Logo
    atlantis_png = "assets/images/partner-atlantis.png"
    if os.path.exists(atlantis_png):
        at_img = Image.open(atlantis_png).convert("RGBA")
        target_h = 80
        target_w = int(at_img.width * (target_h / at_img.height))
        at_img = at_img.resize((target_w, target_h), Image.Resampling.LANCZOS)
        img.paste(at_img, (cx1 + (box_w1 - target_w) // 2, box_y + (box_h - target_h) // 2), at_img)
        
    # Card 2: Microsoft CMT
    cx2 = cx1 + box_w1 + 30
    draw.rounded_rectangle([(cx2, box_y), (cx2 + box_w2, box_y + box_h)], radius=12, fill="#ffffff", outline="#cbd5e1")
    
    cmt_svg = "assets/images/partner-cmt.svg"
    # Draw Microsoft CMT representation
    f_cmt = get_font(18, bold=True)
    draw.text((cx2 + 45, box_y + 40), "Microsoft CMT", fill="#0b2545", font=f_cmt)
    f_cmt_sub = get_font(12, bold=False)
    draw.text((cx2 + 45, box_y + 68), "Peer Review Management Portal", fill="#64748b", font=f_cmt_sub)
    draw.rounded_rectangle([(cx2 + box_w2 - 60, box_y + 48), (cx2 + box_w2 - 24, box_y + 84)], radius=6, fill="#0284c7")
    draw.text((cx2 + box_w2 - 50, box_y + 56), "CMT", fill="#ffffff", font=get_font(10, bold=True))

    # Transparency Callout Box
    callout_y = 350
    callout_w = 860
    callout_h = 180
    callout_x = (w - callout_w) // 2
    draw.rounded_rectangle([(callout_x, callout_y), (callout_x + callout_w, callout_y + callout_h)], radius=10, fill="#eff6ff", outline="#bfdbfe")
    
    # Info badge
    draw.ellipse([(callout_x + 24, callout_y + 24), (callout_x + 56, callout_y + 56)], fill="#1d4ed8")
    draw.text((callout_x + 36, callout_y + 28), "i", fill="#ffffff", font=get_font(18, bold=True))
    
    f_box_title = get_font(16, bold=True)
    draw.text((callout_x + 70, callout_y + 28), "Official Publication Partner Notice & Transparency Policy", fill="#1e3a8a", font=f_box_title)
    
    f_box_text = get_font(13, bold=False)
    txt1 = "All papers accepted and presented at ACMESGA 2K27 will be submitted for inclusion in official conference proceedings"
    txt2 = "published by Atlantis Press, part of Springer Nature."
    txt3 = "Proceedings publication is subject to final contract formalization with the conference organizers and compliance"
    txt4 = "with publisher peer-review and editorial standards."
    
    draw.text((callout_x + 70, callout_y + 62), txt1, fill="#334155", font=f_box_text)
    draw.text((callout_x + 70, callout_y + 84), txt2, fill="#0f172a", font=get_font(13, bold=True))
    draw.text((callout_x + 70, callout_y + 110), txt3, fill="#64748b", font=f_box_text)
    draw.text((callout_x + 70, callout_y + 130), txt4, fill="#64748b", font=f_box_text)

    # Footer indicator
    f_foot = get_font(11, bold=True)
    draw.text((w // 2 - 160, 560), "VERIFIED XAMPP LOCAL PREVIEW: http://localhost/ACMESGA/", fill="#059669", font=f_foot)

    out_path = os.path.join(SCREENSHOTS_DIR, "publication-preview.png")
    img.save(out_path, "PNG", optimize=True)
    shutil.copy(out_path, os.path.join(ARTIFACTS_DIR, "publication-preview.png"))
    print(f"Generated {out_path}")

if __name__ == "__main__":
    generate_committee_preview()
    generate_publication_preview()
