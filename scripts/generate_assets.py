#!/usr/bin/env python3
"""
Generate SVGs for ACMESGA 2K27 Branding & Media Assets
"""
import os

os.makedirs("assets/images/speakers", exist_ok=True)

# 1. JIS College of Engineering Logo / Crest SVG
jisce_logo = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 90" width="340" height="90">
  <defs>
    <linearGradient id="crestGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#0b2545"/>
      <stop offset="100%" stop-color="#133e87"/>
    </linearGradient>
    <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#f59e0b"/>
      <stop offset="100%" stop-color="#d97706"/>
    </linearGradient>
  </defs>
  <!-- Shield Background -->
  <g transform="translate(10, 8)">
    <path d="M35 5 L65 5 Q70 5 70 10 L70 42 C70 65 35 75 35 75 C35 75 0 65 0 42 L0 10 Q0 5 5 5 Z" fill="url(#crestGrad)" stroke="#d97706" stroke-width="2.5"/>
    <!-- Torch / Flame Symbol -->
    <path d="M35 16 C38 23 44 28 41 36 C39 42 32 44 32 49 C32 50 35 51 35 51 C32 48 30 45 30 41 C30 35 37 31 35 16 Z" fill="url(#goldGrad)"/>
    <!-- Book / Foundation Lines -->
    <path d="M18 56 Q35 50 52 56 L52 60 Q35 54 18 60 Z" fill="#ffffff"/>
    <circle cx="35" cy="40" r="3" fill="#ffffff"/>
  </g>
  <!-- Typography Group -->
  <text x="95" y="32" font-family="'Plus Jakarta Sans', Inter, sans-serif" font-weight="900" font-size="22" fill="#0b2545" letter-spacing="-0.5">JIS COLLEGE</text>
  <text x="95" y="49" font-family="'Plus Jakarta Sans', Inter, sans-serif" font-weight="700" font-size="14" fill="#d97706" letter-spacing="1.5">OF ENGINEERING</text>
  <text x="95" y="66" font-family="Inter, sans-serif" font-weight="600" font-size="10.5" fill="#475569" letter-spacing="0.3">AN AUTONOMOUS INSTITUTION • NAAC 'A'</text>
</svg>'''

with open("assets/images/logo-jisce.svg", "w") as f:
    f.write(jisce_logo)

# 2. ACMESGA 2K27 Modern Monogram / Logo SVG
acmesga_logo = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 80" width="320" height="80">
  <defs>
    <linearGradient id="acmeBlue" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#1d4ed8"/>
      <stop offset="100%" stop-color="#0b2545"/>
    </linearGradient>
    <linearGradient id="acmeGold" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="#f59e0b"/>
      <stop offset="100%" stop-color="#d97706"/>
    </linearGradient>
  </defs>
  <!-- Modern Hexagon Tech Icon -->
  <g transform="translate(10, 8)">
    <polygon points="32,2 62,18 62,50 32,66 2,50 2,18" fill="url(#acmeBlue)" stroke="#d97706" stroke-width="2"/>
    <!-- Wave / Signal -->
    <path d="M12 34 Q20 22 26 34 T40 34 T52 34" fill="none" stroke="#60a5fa" stroke-width="2.5" stroke-linecap="round"/>
    <!-- Medical Pulse Peak & Power Bolt -->
    <path d="M22 34 L28 34 L32 18 L36 48 L40 34 L46 34" fill="none" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
  </g>
  <!-- Acronym Text -->
  <text x="86" y="38" font-family="'Plus Jakarta Sans', Inter, sans-serif" font-weight="900" font-size="28" fill="#0b2545" letter-spacing="-1">ACMESGA</text>
  <text x="228" y="38" font-family="'Plus Jakarta Sans', Inter, sans-serif" font-weight="900" font-size="28" fill="#d97706">2K27</text>
  <text x="86" y="56" font-family="Inter, sans-serif" font-weight="600" font-size="9.5" fill="#475569" letter-spacing="0.5">COMMUNICATION • MEDICAL • SMART GRID</text>
</svg>'''

with open("assets/images/logo-acmesga.svg", "w") as f:
    f.write(acmesga_logo)

# 3. CRC Press / Taylor & Francis Logo Badge SVG
crc_logo = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 60" width="200" height="60">
  <rect width="200" height="60" rx="8" fill="#ffffff" stroke="#e2e8f0" stroke-width="1.5"/>
  <text x="18" y="32" font-family="Georgia, serif" font-weight="bold" font-size="20" fill="#0f172a">CRC Press</text>
  <text x="18" y="47" font-family="sans-serif" font-size="10.5" fill="#64748b" font-weight="600">Taylor &amp; Francis Group</text>
  <circle cx="165" cy="30" r="14" fill="#0284c7" opacity="0.15"/>
  <path d="M160 30 L165 24 L170 30 L165 36 Z" fill="#0284c7"/>
</svg>'''

with open("assets/images/partner-crc.svg", "w") as f:
    f.write(crc_logo)

# 4. Scopus Badge SVG
scopus_logo = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 50" width="160" height="50">
  <rect width="160" height="50" rx="6" fill="#ffffff" stroke="#e2e8f0" stroke-width="1.5"/>
  <circle cx="25" cy="25" r="11" fill="#ea580c"/>
  <text x="45" y="31" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="17" fill="#1e293b">Scopus</text>
  <text x="110" y="24" font-family="sans-serif" font-size="8" fill="#ea580c" font-weight="bold">INDEXED</text>
</svg>'''

with open("assets/images/partner-scopus.svg", "w") as f:
    f.write(scopus_logo)

# 5. Web of Science Badge SVG
wos_logo = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 180 50" width="180" height="50">
  <rect width="180" height="50" rx="6" fill="#ffffff" stroke="#e2e8f0" stroke-width="1.5"/>
  <text x="16" y="28" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="14.5" fill="#0b2545">WEB OF SCIENCE</text>
  <text x="16" y="41" font-family="sans-serif" font-size="9" fill="#64748b" font-weight="600">Clarivate Analytics</text>
</svg>'''

with open("assets/images/partner-wos.svg", "w") as f:
    f.write(wos_logo)

# 6. Microsoft CMT Badge SVG
cmt_logo = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 180 50" width="180" height="50">
  <rect width="180" height="50" rx="6" fill="#ffffff" stroke="#e2e8f0" stroke-width="1.5"/>
  <rect x="14" y="14" width="9" height="9" fill="#f25022"/>
  <rect x="25" y="14" width="9" height="9" fill="#7fba00"/>
  <rect x="14" y="25" width="9" height="9" fill="#00a4ef"/>
  <rect x="25" y="25" width="9" height="9" fill="#ffb900"/>
  <text x="42" y="30" font-family="Segoe UI, sans-serif" font-weight="bold" font-size="14" fill="#24292f">Microsoft CMT</text>
  <text x="42" y="42" font-family="sans-serif" font-size="8.5" fill="#64748b">Submission Portal</text>
</svg>'''

with open("assets/images/partner-cmt.svg", "w") as f:
    f.write(cmt_logo)

# 7. JISCE Campus Illustration SVG
campus_svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 400" width="800" height="400">
  <defs>
    <linearGradient id="skyGrad" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#0b2545"/>
      <stop offset="60%" stop-color="#1e3a8a"/>
      <stop offset="100%" stop-color="#3b82f6"/>
    </linearGradient>
    <linearGradient id="buildingGrad" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#f8fafc"/>
      <stop offset="100%" stop-color="#cbd5e1"/>
    </linearGradient>
    <linearGradient id="lawnGrad" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#059669"/>
      <stop offset="100%" stop-color="#047857"/>
    </linearGradient>
  </defs>
  <!-- Sky -->
  <rect width="800" height="300" fill="url(#skyGrad)"/>
  <!-- Sun / Horizon Glow -->
  <circle cx="400" cy="220" r="140" fill="#fbbf24" opacity="0.2"/>
  <!-- Campus Lawn -->
  <path d="M0 270 Q400 240 800 270 L800 400 L0 400 Z" fill="url(#lawnGrad)"/>
  <!-- Central Architectural Academic Block (Block A) -->
  <g transform="translate(150, 110)">
    <!-- Main Center Wing -->
    <rect x="150" y="20" width="200" height="150" fill="url(#buildingGrad)" stroke="#64748b" stroke-width="1.5"/>
    <polygon points="130,20 250,-20 370,20" fill="#d97706"/>
    <text x="250" y="10" font-family="'Plus Jakarta Sans', sans-serif" font-weight="900" font-size="12" fill="#ffffff" text-anchor="middle">JIS COLLEGE OF ENGINEERING</text>
    <!-- Left Wing -->
    <rect x="50" y="50" width="110" height="120" fill="#e2e8f0" stroke="#64748b" stroke-width="1.5"/>
    <!-- Right Wing -->
    <rect x="340" y="50" width="110" height="120" fill="#e2e8f0" stroke="#64748b" stroke-width="1.5"/>
    <!-- Windows Matrix Center -->
    <g fill="#0b2545" opacity="0.85">
      <rect x="180" y="45" width="25" height="35" rx="3"/><rect x="220" y="45" width="25" height="35" rx="3"/><rect x="255" y="45" width="25" height="35" rx="3"/><rect x="295" y="45" width="25" height="35" rx="3"/>
      <rect x="180" y="95" width="25" height="35" rx="3"/><rect x="220" y="95" width="25" height="35" rx="3"/><rect x="255" y="95" width="25" height="35" rx="3"/><rect x="295" y="95" width="25" height="35" rx="3"/>
      <!-- Entrance Grand Portico -->
      <polygon points="215,170 215,135 285,135 285,170" fill="#d97706"/>
      <rect x="235" y="145" width="30" height="25" fill="#07192f"/>
    </g>
    <!-- Windows Wings -->
    <g fill="#1e3a8a" opacity="0.75">
      <rect x="70" y="65" width="20" height="25" rx="2"/><rect x="105" y="65" width="20" height="25" rx="2"/><rect x="130" y="65" width="20" height="25" rx="2"/>
      <rect x="70" y="105" width="20" height="25" rx="2"/><rect x="105" y="105" width="20" height="25" rx="2"/><rect x="130" y="105" width="20" height="25" rx="2"/>
      <rect x="355" y="65" width="20" height="25" rx="2"/><rect x="385" y="65" width="20" height="25" rx="2"/><rect x="415" y="65" width="20" height="25" rx="2"/>
      <rect x="355" y="105" width="20" height="25" rx="2"/><rect x="385" y="105" width="20" height="25" rx="2"/><rect x="415" y="105" width="20" height="25" rx="2"/>
    </g>
  </g>
  <!-- Flagpost -->
  <line x1="400" y1="50" x2="400" y2="88" stroke="#ffffff" stroke-width="2"/>
  <polygon points="400,50 422,57 400,64" fill="#f59e0b"/>
  <!-- Trees and Landscaping -->
  <circle cx="160" cy="275" r="35" fill="#047857"/>
  <circle cx="210" cy="285" r="28" fill="#059669"/>
  <circle cx="590" cy="285" r="28" fill="#059669"/>
  <circle cx="640" cy="275" r="35" fill="#047857"/>
  <!-- Pathway -->
  <polygon points="360,400 440,400 415,280 385,280" fill="#e2e8f0" opacity="0.8"/>
  <text x="400" y="370" font-family="'Plus Jakarta Sans', sans-serif" font-weight="900" font-size="16" fill="#0b2545" text-anchor="middle" letter-spacing="1">KALYANI CAMPUS, WEST BENGAL</text>
</svg>'''

with open("assets/images/campus-illustration.svg", "w") as f:
    f.write(campus_svg)

# 8. Speaker SVG Avatars
def make_avatar(filename, name, initials, bg="#0b2545", stroke="#d97706"):
    svg = f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 160" width="160" height="160">
  <defs>
    <linearGradient id="grad_{initials}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{bg}"/>
      <stop offset="100%" stop-color="#133e87"/>
    </linearGradient>
  </defs>
  <circle cx="80" cy="80" r="76" fill="url(#grad_{initials})" stroke="{stroke}" stroke-width="4"/>
  <!-- Silhouette / Initials -->
  <circle cx="80" cy="62" r="30" fill="#ffffff" opacity="0.25"/>
  <path d="M34 135 C34 105 52 95 80 95 C108 95 126 105 126 135 Z" fill="#ffffff" opacity="0.25"/>
  <text x="80" y="92" font-family="'Plus Jakarta Sans', sans-serif" font-weight="900" font-size="34" fill="#ffffff" text-anchor="middle">{initials}</text>
</svg>'''
    with open(filename, "w") as f:
        f.write(svg)

make_avatar("assets/images/speakers/speaker-rehtanz.svg", "Prof. Dr. Christian Rehtanz", "CR", "#0b2545", "#f59e0b")
make_avatar("assets/images/speakers/speaker-wang.svg", "Prof. Dr. Wang Lipo", "WL", "#064e3b", "#10b981")
make_avatar("assets/images/speakers/speaker-sadhu.svg", "Prof. (Dr.) P. K. Sadhu", "PS", "#1e3a8a", "#f59e0b")
make_avatar("assets/images/speakers/speaker-nayak.svg", "Dr. Debobrata Nayak", "DN", "#312e81", "#38bdf8")
make_avatar("assets/images/patron-taranjit.svg", "Sardar Taranjit Singh", "TS", "#0b2545", "#d97706")
make_avatar("assets/images/chair-partha.svg", "Prof. (Dr.) Partha Sarkar", "PS", "#133e87", "#f59e0b")

print("All vector assets generated successfully.")
