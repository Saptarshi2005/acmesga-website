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

    # Extract the nav links
    nav_match = re.search(r'(<nav class="nav-menu"[^>]*>.*?</nav>)', content, re.DOTALL)
    if not nav_match:
        print(f"Skipping {filename}: nav-menu not found")
        continue
    nav_menu_html = nav_match.group(1)

    # Determine submission button target
    submit_href = "submission-registration.html"

    new_header = f"""  <!-- Primary Site Header (Two-Tier Academic Conference Layout) -->
  <header class="site-header" role="banner">
    <!-- Tier 1: Identity & Actions Bar -->
    <div class="header-main-bar">
      <div class="container header-main-container">
        <a href="index.html" class="brand-lockup" aria-label="ACMESGA 2K27 Homepage">
          <img src="assets/images/logo-jisce.svg" alt="JIS College of Engineering Crest" class="brand-crest">
          <div class="brand-divider" aria-hidden="true"></div>
          <div class="brand-info">
            <div class="brand-title">ACMESGA <span class="edition-gold">2K27</span></div>
            <div class="brand-subtitle">3rd International Conference • April 23–24, 2027</div>
          </div>
        </a>

        <!-- Header Actions -->
        <div class="header-actions">
          <div class="a11y-controls" role="group" aria-label="Accessibility display controls">
            <button id="toggle-contrast" class="a11y-btn" title="Toggle High Contrast Mode" aria-pressed="false">Contrast</button>
            <button id="font-decrease" class="a11y-btn" title="Decrease Font Size">A-</button>
            <button id="font-reset" class="a11y-btn" title="Default Font Size">A</button>
            <button id="font-increase" class="a11y-btn" title="Increase Font Size">A+</button>
          </div>
          <a href="{submit_href}" class="btn btn-primary btn-sm cta-submit">
            <span>Submit via CMT</span> &rarr;
          </a>
          <button id="mobile-nav-toggle" class="mobile-nav-toggle" aria-label="Open Navigation Menu" aria-expanded="false">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Tier 2: Dedicated Navigation Bar -->
    <nav class="header-nav-bar" role="navigation" aria-label="Main Navigation">
      <div class="container">
        {nav_menu_html}
      </div>
    </nav>
  </header>"""

    # Replace old header
    pattern = r'<header class="site-header"[^>]*>.*?</header>'
    content = re.sub(pattern, new_header, content, flags=re.DOTALL)

    with open(filename, "w", encoding="utf-8") as f:
        f.write(content)
    print(f"Updated header in {filename}")
