import os
import re

html_files = [
    "index.html",
    "about.html",
    "call-for-papers.html",
    "dates.html",
    "submission-registration.html",
    "programme.html",
    "committee.html",
    "venue-contact.html",
    "downloads.html",
    "archive.html"
]

for filename in html_files:
    if not os.path.exists(filename):
        continue
    with open(filename, "r", encoding="utf-8") as f:
        content = f.read()

    # 1. Favicon in head
    if 'rel="icon"' not in content:
        content = content.replace(
            '</head>',
            '  <link rel="icon" type="image/png" href="assets/images/favicon.png">\n  <link rel="shortcut icon" href="favicon.ico">\n</head>'
        )

    # 2. Header logo
    content = content.replace(
        '<img src="assets/images/logo-jisce.svg" alt="JIS College of Engineering Crest" class="brand-crest">',
        '<img src="assets/images/logo-jisce.png" alt="JIS College of Engineering" class="brand-crest">'
    )
    content = content.replace(
        '<img src="assets/images/logo-jisce.svg" alt="JIS College of Engineering" class="brand-crest">',
        '<img src="assets/images/logo-jisce.png" alt="JIS College of Engineering" class="brand-crest">'
    )

    # 3. Footer logo
    footer_pattern = r'<img src="assets/images/logo-jisce\.svg" alt="JIS College of Engineering"[^>]*>'
    footer_replacement = '<div style="background: rgba(255, 255, 255, 0.95); display: inline-block; padding: 6px 14px; border-radius: 6px; margin-bottom: 1.25rem;"><img src="assets/images/logo-jisce.png" alt="JIS College of Engineering" style="height: 42px; width: auto; display: block;"></div>'
    
    # Check if footer logo is already wrapped
    if 'style="background: rgba(255, 255, 255, 0.95);' not in content:
        content = re.sub(footer_pattern, footer_replacement, content)
    else:
        content = content.replace('assets/images/logo-jisce.svg', 'assets/images/logo-jisce.png')

    with open(filename, "w", encoding="utf-8") as f:
        f.write(content)
    print(f"Updated logo and favicon in {filename}")
