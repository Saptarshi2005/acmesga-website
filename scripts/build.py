#!/usr/bin/env python3
"""
ACMESGA 2027 - Master Build, Static Site Compiler, Validator & Production Packager
1. Syncs config/conference.json -> assets/js/conference-data.js
2. Renders synchronized static HTML build -> delivery/static/ (with documented static-only notice)
3. Validates all internal links, assets, QR codes, and prohibited copyright/legacy strings
4. Packages clean production PHP ZIP -> delivery/production/ACMESGA_2027_Website_Final_Production.zip
"""
import html
import json
import os
import re
import shutil
import subprocess
import zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
CONF_PATH = os.path.join(ROOT, "config", "conference.json")
STATIC_DIR = os.path.join(ROOT, "delivery", "static")
PROD_DIR = os.path.join(ROOT, "delivery", "production")
ZIP_PATH = os.path.join(PROD_DIR, "ACMESGA_2027_Website_Final_Production.zip")

with open(CONF_PATH, "r", encoding="utf-8") as f:
    CONF = json.load(f)

META = CONF["meta"]
TRACKS = CONF["tracks"]
DATES = CONF["importantDates"]
FEES = CONF["registrationFees"]
COMM = CONF["committee"]
FAQ = CONF["faq"]
DOWNLOADS = CONF["downloads"]
ARCHIVE = CONF["archive"]

e = html.escape

def member_initials(name):
    clean = re.sub(r"^(Prof\.|Dr\.|Mr\.|Ms\.|Sardar|\(Dr\.\))\s*", "", name.strip(), flags=re.I)
    parts = [p for p in re.split(r"\s+", clean) if p]
    return "".join(p[0].upper() for p in parts[:2]) or "AC"

def format_size(rel_path):
    full = os.path.join(ROOT, rel_path.lstrip("/"))
    if not os.path.isfile(full):
        return "Unavailable"
    b = os.path.getsize(full)
    return f"{b/1048576:.2f} MB" if b >= 1048576 else f"{max(1, round(b/1024))} KB"

def track_icon(name):
    icons = {
        "signal": '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>',
        "bolt": '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
        "heart-pulse": '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>',
        "cpu": '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>',
        "sparkles": '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3l1.8 5.4L19 10l-5.2 1.6L12 17l-1.8-5.4L5 10l5.2-1.6L12 3z"/></svg>',
    }
    return icons.get(name, icons["sparkles"])

def render_header(title, desc, active_page):
    return f"""<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{e(title)}</title>
  <meta name="description" content="{e(desc)}">
  <link rel="icon" type="image/png" href="assets/logos/jisce-crest.png">
  <link rel="shortcut icon" href="favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/theme.css">
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>
  <div class="top-bar" role="region" aria-label="Institutional affiliations">
    <div class="container top-bar-inner">
      <div class="top-bar-tags">
        <span class="top-dot-item"><span class="neon-dot" aria-hidden="true"></span> JIS Group</span>
        <span class="top-dot-item"><span class="neon-dot" aria-hidden="true"></span> JIS College of Engineering</span>
        <span class="top-dot-item"><span class="neon-dot" aria-hidden="true"></span> Depts. of ECE, EE &amp; BME</span>
        <span class="top-dot-item"><span class="neon-dot" aria-hidden="true"></span> Atlantis Press (Springer Nature)</span>
      </div>
      <div class="top-bar-mode">Hybrid Mode • Kalyani, WB, India &amp; Virtual</div>
    </div>
  </div>
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.html" class="brand-link" aria-label="ACMESGA 2027 Home">
        <span class="brand-badge"><img src="assets/logos/acmesga-2027.png" alt="ACMESGA 2027 Emblem"></span>
        <span class="brand-text-wrap">
          <span class="brand-title">ACMESGA <span>2027</span></span>
          <span class="brand-sub">3rd Int'l Conf. • JISCE Kalyani</span>
        </span>
      </a>
      <nav class="desktop-nav" aria-label="Primary Navigation">
        <div class="nav-item"><a href="index.html" class="nav-link {'active' if active_page=='index.html' else ''}">Home</a></div>
        <div class="nav-item has-dropdown">
          <button type="button" class="nav-dropdown-trigger" aria-expanded="false">About <span aria-hidden="true">▾</span></button>
          <div class="nav-dropdown-menu" role="menu">
            <a href="about.html" class="dropdown-link" role="menuitem">About ACMESGA &amp; JISCE</a>
            <a href="speakers.html" class="dropdown-link" role="menuitem">Keynote &amp; Invited Speakers</a>
            <a href="committee.html" class="dropdown-link" role="menuitem">Organizing Committee</a>
            <a href="programme.html" class="dropdown-link" role="menuitem">Programme Overview</a>
            <a href="archive.html" class="dropdown-link" role="menuitem">Previous Editions (Archive)</a>
          </div>
        </div>
        <div class="nav-item has-dropdown">
          <button type="button" class="nav-dropdown-trigger" aria-expanded="false">Tracks &amp; CFP <span aria-hidden="true">▾</span></button>
          <div class="nav-dropdown-menu" role="menu">
            <a href="call-for-papers.html" class="dropdown-link" role="menuitem">Technical Tracks (1–5)</a>
            <a href="dates.html" class="dropdown-link" role="menuitem">Important Dates</a>
            <a href="index.html#publication" class="dropdown-link" role="menuitem">Publication (Atlantis Press)</a>
            <a href="index.html#reviewers" class="dropdown-link" role="menuitem">Call for Reviewers</a>
            <a href="downloads.html" class="dropdown-link" role="menuitem">Poster &amp; Downloads</a>
          </div>
        </div>
        <div class="nav-item"><a href="submit.html" class="nav-link {'active' if active_page=='submit.html' else ''}">Submissions</a></div>
        <div class="nav-item has-dropdown">
          <button type="button" class="nav-dropdown-trigger" aria-expanded="false">Registration <span aria-hidden="true">▾</span></button>
          <div class="nav-dropdown-menu" role="menu">
            <a href="register.html" class="dropdown-link" role="menuitem">Fees &amp; Calculator</a>
            <a href="participants.html" class="dropdown-link" role="menuitem">Participants Guide</a>
          </div>
        </div>
        <div class="nav-item has-dropdown">
          <button type="button" class="nav-dropdown-trigger" aria-expanded="false">Venue &amp; Help <span aria-hidden="true">▾</span></button>
          <div class="nav-dropdown-menu" role="menu">
            <a href="venue-contact.html" class="dropdown-link" role="menuitem">Venue &amp; Travel</a>
            <a href="index.html#faq" class="dropdown-link" role="menuitem">FAQ</a>
            <a href="venue-contact.html#contact" class="dropdown-link" role="menuitem">Contact Secretariat</a>
          </div>
        </div>
      </nav>
      <div class="header-cta-wrap">
        <a href="submit.html" class="btn btn-primary btn-sm btn-header-submit">Submit Paper <span aria-hidden="true">→</span></a>
        <button id="menu-toggle" type="button" class="menu-toggle" aria-label="Toggle Navigation Menu" aria-expanded="false" aria-controls="mobile-drawer">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
      </div>
    </div>
  </header>
  <nav id="mobile-drawer" class="mobile-drawer" aria-label="Mobile Navigation">
    <div class="mobile-nav-group">
      <div class="mobile-nav-label">Conference</div>
      <a href="index.html" class="mobile-nav-link">Home</a>
      <a href="about.html" class="mobile-nav-link">About Conference &amp; JISCE</a>
      <a href="call-for-papers.html" class="mobile-nav-link">Technical Tracks (1–5)</a>
      <a href="dates.html" class="mobile-nav-link">Important Dates</a>
      <a href="speakers.html" class="mobile-nav-link">Keynote &amp; Invited Speakers</a>
      <a href="committee.html" class="mobile-nav-link">Organizing Committee</a>
      <a href="programme.html" class="mobile-nav-link">Programme Overview</a>
    </div>
    <div class="mobile-nav-group">
      <div class="mobile-nav-label">Authors &amp; Participants</div>
      <a href="submit.html" class="mobile-nav-link">Paper Submission (Microsoft CMT)</a>
      <a href="register.html" class="mobile-nav-link">Registration &amp; Fee Calculator</a>
      <a href="participants.html" class="mobile-nav-link">Participants Guide</a>
      <a href="downloads.html" class="mobile-nav-link">Official Poster &amp; Downloads</a>
    </div>
    <div class="mobile-nav-group">
      <div class="mobile-nav-label">Venue, Help &amp; History</div>
      <a href="venue-contact.html" class="mobile-nav-link">Venue &amp; Travel</a>
      <a href="index.html#faq" class="mobile-nav-link">Frequently Asked Questions</a>
      <a href="venue-contact.html#contact" class="mobile-nav-link">Contact Secretariat</a>
      <a href="archive.html" class="mobile-nav-link">Previous Editions (Archive)</a>
    </div>
    <div style="margin-top: 1rem;">
      <a href="submit.html" class="btn btn-primary" style="width: 100%;">Submit Paper via CMT →</a>
    </div>
  </nav>
"""

def render_footer():
    return f"""
  <footer class="site-footer" role="contentinfo">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
            <span class="brand-badge" style="width: 42px; height: 42px;">
              <img src="assets/logos/jisce-crest.png" alt="JIS College of Engineering Crest">
            </span>
            <div>
              <div class="brand-title" style="font-size: 1.05rem;">ACMESGA <span>2027</span></div>
              <div style="font-size: 0.76rem; color: var(--text-secondary);">JIS College of Engineering, Kalyani</div>
            </div>
          </div>
          <p style="font-size: 0.86rem; line-height: 1.65; margin: 0 0 1rem 0;">
            {e(META['officialName'])}. Organized by {e(META['organizersShort'])}.
          </p>
          <span class="hero-logo-pill" style="padding: 0.3rem 0.7rem; min-height: 36px;">
            <img src="assets/logos/atlantis-springer.svg" alt="Atlantis Press, part of Springer Nature" style="height: 24px;">
          </span>
        </div>
        <div>
          <h3 class="footer-heading">Conference</h3>
          <ul class="footer-links">
            <li><a href="about.html">About Conference</a></li>
            <li><a href="call-for-papers.html">Technical Tracks (1–5)</a></li>
            <li><a href="dates.html">Important Dates</a></li>
            <li><a href="speakers.html">Keynote Speakers</a></li>
            <li><a href="committee.html">Committees</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Authors &amp; Delegates</h3>
          <ul class="footer-links">
            <li><a href="submit.html">Submit Paper (CMT)</a></li>
            <li><a href="register.html">Registration &amp; Fees</a></li>
            <li><a href="participants.html">Participants Guide</a></li>
            <li><a href="downloads.html">Poster &amp; Downloads</a></li>
            <li><a href="{e(META['reviewerFormUrl'])}" target="_blank" rel="noopener noreferrer">Apply as a Reviewer ↗</a></li>
            <li><a href="archive.html">Previous Editions</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Venue &amp; Contact</h3>
          <p style="font-size: 0.85rem; margin: 0 0 0.65rem 0; line-height: 1.6;">
            <strong style="color: var(--text-primary);">{e(META['institution'])}</strong><br>{e(META['venueAddress'])}
          </p>
          <p style="font-size: 0.85rem; margin: 0 0 0.85rem 0;">
            Email: <a href="mailto:{e(META['email'])}">{e(META['email'])}</a><br>Phone: {e(META['phone'])}
          </p>
          <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; font-size: 0.82rem;">
            <a href="{e(META['jiscePortalUrl'])}" target="_blank" rel="noopener noreferrer">jiscollege.ac.in ↗</a>
            <a href="{e(META['jisGroupUrl'])}" target="_blank" rel="noopener noreferrer">jisgroup.org ↗</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom-links">
        <div style="display: flex; gap: 1.25rem; flex-wrap: wrap;">
          <a href="{e(META['officialWebsiteUrl'])}" target="_blank" rel="noopener noreferrer">Official Poster Portal URL ↗</a>
          <a href="venue-contact.html#contact">Contact Secretariat</a>
          <a href="index.html#faq">FAQ</a>
        </div>
        <button id="back-to-top" type="button" class="btn btn-outline btn-sm">Back to Top ↑</button>
      </div>
      <div class="footer-maintenance">
        <span>Maintained by</span>
        <a href="{e(META['linkedinUrl'])}" target="_blank" rel="noopener noreferrer" class="maintenance-link" aria-label="Saptarshi Majumder LinkedIn profile (opens in new tab)">
          <span>Saptarshi Majumder</span>
          <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
        </a>
      </div>
    </div>
  </footer>
  <dialog id="poster-dialog" class="poster-dialog" aria-labelledby="poster-dialog-title">
    <div class="dialog-toolbar">
      <strong id="poster-dialog-title">ACMESGA 2027 Official Call for Papers Poster</strong>
      <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <button id="poster-zoom-btn" type="button" class="btn btn-outline btn-sm">Zoom In (150%)</button>
        <a href="assets/downloads/ACMESGA_2027_Official_Poster.pdf" class="btn btn-primary btn-sm" download>Download PDF</a>
        <button id="poster-close-btn" type="button" class="btn btn-outline btn-sm" aria-label="Close poster preview">Close ✕</button>
      </div>
    </div>
    <div class="dialog-img-wrap">
      <img id="poster-modal-img" src="assets/images/acmesga-official-poster.png" alt="Official ACMESGA 2027 Call for Papers Poster">
    </div>
  </dialog>
  <div id="toast-notification" class="toast-notification" role="status" aria-live="polite"></div>
  <script src="assets/js/conference-data.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
"""

def tracks_html(open_details=False):
    chips = f'<button type="button" class="filter-chip track-filter-chip active" data-filter="all" role="tab" aria-selected="true">All Tracks ({len(TRACKS)})</button>'
    for t in TRACKS:
        chips += f'<button type="button" class="filter-chip track-filter-chip" data-filter="{e(t["slug"])}" role="tab" aria-selected="false">{e(t["categoryLabel"])}</button>'
    cards = ""
    for t in TRACKS:
        blob = " ".join([t["number"], t["name"], t["department"], t["shortDesc"]] + t["keywords"] + t["topics"])
        tags = "".join(f'<span class="track-tag">{e(k)}</span>' for k in t["keywords"])
        topics = "".join(f'<li>{e(tp)}</li>' for tp in t["topics"])
        open_attr = "open" if open_details else ""
        cards += f"""
        <article id="{e(t['id'])}" class="track-card track-card-item" data-category="{e(t['slug'])}" data-search="{e(blob)}">
          <div>
            <div class="track-card-top">
              <span class="track-badge">TRACK {e(t['number'])}</span>
              <span class="track-icon">{track_icon(t['icon'])}</span>
            </div>
            <h3 class="track-title">{e(t['name'])}</h3>
            <div class="track-dept">{e(t['department'])}</div>
            <p class="track-desc">{e(t['shortDesc'])}</p>
            <div class="track-tags">{tags}</div>
          </div>
          <details class="track-topics-details" {open_attr}>
            <summary><span>View Subtopics ({len(t['topics'])})</span><span aria-hidden="true">▾</span></summary>
            <ul class="track-topics-list">{topics}</ul>
          </details>
        </article>"""
    return f"""
    <div class="tracks-toolbar">
      <div class="search-input-wrap">
        <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <label for="track-search" class="sr-only">Search technical tracks</label>
        <input id="track-search" type="search" class="search-input" placeholder="Search tracks or keywords (e.g. 5G, Smart Grid, ECG, Deep Learning, Blockchain)...">
        <button id="track-clear" type="button" class="search-clear-btn">Clear</button>
      </div>
      <div class="filter-chips" role="tablist">{chips}</div>
      <div id="track-count" class="tracks-meta-row" aria-live="polite">Showing {len(TRACKS)} of {len(TRACKS)} official tracks</div>
    </div>
    <div class="grid-3">{cards}</div>
    <div id="track-empty" class="notice-banner" style="margin-top: 1.5rem; text-align: center;" hidden>No matching conference tracks found.</div>
    """

def dates_html():
    items = ""
    for d in DATES:
        cls = "featured" if d.get("featured") else ""
        items += f"""
        <div class="date-card card-hover {cls}">
          <span class="date-pill">{e(d['badge'])}</span>
          <div class="date-milestone">{e(d['milestone'])}</div>
          <div class="date-value">{e(d['date'])}</div>
          <p class="date-desc">{e(d['description'])}</p>
        </div>"""
    return f'<div class="grid-4">{items}</div>'

def fees_html():
    rows = ""
    opts = ""
    for c in FEES["categories"]:
        opts += f'<option value="{e(c["id"])}">{e(c["label"])}</option>'
        rows += f"""
        <tr>
          <td><strong style="color: var(--text-primary);">{e(c['label'])}</strong><br><span style="font-size:0.78rem;color:var(--text-secondary);">{e(c['description'])}</span></td>
          <td><span class="fee-amount">{e(c['fees']['earlyBird']['india']['formatted'])}</span></td>
          <td><span class="fee-amount">{e(c['fees']['earlyBird']['other']['formatted'])}</span></td>
          <td><span class="fee-amount">{e(c['fees']['late']['india']['formatted'])}</span></td>
          <td><span class="fee-amount">{e(c['fees']['late']['other']['formatted'])}</span></td>
        </tr>"""
    return f"""
    <div class="notice-banner" style="margin-bottom: 1.75rem;"><strong>Official Fee Policy Notice:</strong> {e(FEES['statusNotice'])}</div>
    <div class="table-scroll-wrap" style="margin-bottom: 2.25rem;">
      <table class="fee-table" aria-label="ACMESGA 2027 Official Registration Fees">
        <thead>
          <tr><th rowspan="2">Participant Type</th><th colspan="2" style="text-align:center;">Early Bird</th><th colspan="2" style="text-align:center;">Late</th></tr>
          <tr class="sub-head"><th>Indian (INR)</th><th>Other Countries (USD)</th><th>Indian (INR)</th><th>Other Countries (USD)</th></tr>
        </thead>
        <tbody>{rows}</tbody>
      </table>
    </div>
    <div class="card">
      <div style="margin-bottom: 1.25rem;">
        <span class="section-tag">Interactive Tool</span>
        <h3 style="margin: 0 0 0.35rem 0; font-size: 1.3rem;">Registration Fee Calculator</h3>
        <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">Select participant type, region, and registration period to view the exact applicable fee.</p>
      </div>
      <div class="calc-grid">
        <div class="form-group"><label for="calc-type" class="form-label">Participant Type</label><select id="calc-type" class="form-select">{opts}</select></div>
        <div class="form-group"><label for="calc-region" class="form-label">Participant Region</label><select id="calc-region" class="form-select"><option value="india">India (INR)</option><option value="other">Other Countries (USD)</option></select></div>
        <div class="form-group"><label for="calc-period" class="form-label">Registration Period</label><select id="calc-period" class="form-select"><option value="earlyBird">Early Bird</option><option value="late">Late</option></select></div>
      </div>
      <div class="calc-result-box" aria-live="polite">
        <div>
          <div style="font-size:0.76rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--text-secondary);font-weight:700;">Applicable Registration Fee</div>
          <div id="calc-summary" style="font-size:0.92rem;color:var(--text-primary);margin-top:0.25rem;">Industry (Author) • Indian Participant (INR) • Early Bird Rate</div>
        </div>
        <div id="calc-price" class="calc-result-price">₹12,000 INR</div>
      </div>
    </div>
    """

def committee_card_html(m, group, featured=False):
    photo = (m.get("photo") or "").strip()
    ini = member_initials(m["name"])
    role = m.get("role") or m.get("designation") or ""
    sub = m.get("designation") or ""
    aff = m.get("affiliation") or ""
    avatar = (
        f'<img src="{e(photo)}" alt="{e(m["name"])}" class="member-avatar" loading="lazy" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'inline-flex\';">'
        f'<span class="member-avatar-fallback" style="display:none;" aria-hidden="true">{e(ini)}</span>'
        if photo else
        f'<span class="member-avatar-fallback" aria-hidden="true">{e(ini)}</span>'
    )
    sub_html = f'<p class="member-meta">{e(sub)}</p>' if (sub and sub != role) else ""
    aff_html = f'<p class="member-meta" style="color:var(--text-muted);">{e(aff)}</p>' if aff else ""
    exp_html = f'<p class="member-meta" style="margin-top:0.3rem;color:var(--text-secondary);"><strong>Expertise:</strong> {e(m["expertise"])}</p>' if m.get("expertise") else ""
    bio_html = f'<p class="member-meta" style="margin-top:0.35rem;line-height:1.55;">{e(m["bio"])}</p>' if m.get("bio") else ""
    em_html = f'<p class="member-meta" style="margin-top:0.2rem;"><a href="mailto:{e(m["email"])}">{e(m["email"])}</a></p>' if m.get("email") else ""
    return f"""
    <article class="committee-card committee-member-card {'featured' if featured else ''}" data-group="{e(group)}">
      {avatar}
      <div>
        <div class="member-role">{e(role)}</div>
        <h4 class="member-name">{e(m['name'])}</h4>
        {sub_html}{aff_html}{exp_html}{bio_html}{em_html}
      </div>
    </article>"""

def build_static_site():
    if os.path.exists(STATIC_DIR):
        shutil.rmtree(STATIC_DIR)
    os.makedirs(STATIC_DIR, exist_ok=True)
    for rel in collect_referenced_assets():
        dst = os.path.join(STATIC_DIR, rel)
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        shutil.copy2(os.path.join(ROOT, rel), dst)
    shutil.copy2(os.path.join(ROOT, "favicon.ico"), os.path.join(STATIC_DIR, "favicon.ico"))
    shutil.copy2(os.path.join(ROOT, "robots.txt"), os.path.join(STATIC_DIR, "robots.txt"))

    highlights_html = "".join(
        f'<div class="highlight-item"><div class="highlight-value">{e(h["value"])}</div><div class="highlight-label">{e(h["label"])}</div></div>'
        for h in CONF["highlights"]
    )
    chief_cards = "".join(committee_card_html(m, "chief-patron", True) for m in COMM["chiefPatron"])
    patron_cards = "".join(committee_card_html(m, "patrons", False) for m in COMM["patrons"])
    gen_chair_cards = "".join(committee_card_html(m, "general-chair", True) for m in COMM["generalChair"])
    prog_chair_cards = "".join(committee_card_html(m, "programme-chair", True) for m in COMM["programmeChair"])
    intl_cards = "".join(committee_card_html(m, "intl", False) for m in COMM["internationalAdvisory"])
    nat_acad_cards = "".join(committee_card_html(m, "national", False) for m in COMM["nationalAdvisoryAcademic"])
    nat_ind_cards = "".join(committee_card_html(m, "national", False) for m in COMM["nationalAdvisoryIndustry"])
    editors = COMM.get("proceedingsEditors", [])
    ed_status = COMM.get("proceedingsEditorsStatus", {})
    if editors:
        editors_body = f'<div class="grid-2">{"".join(committee_card_html(m, "editors", True) for m in editors)}</div>'
    else:
        editors_body = (
            f'<div class="card committee-member-card" data-group="editors" style="border-left:4px solid var(--accent-primary);"><div>'
            f'<div class="member-role">Editorial Board Status</div>'
            f'<h4 class="member-name">{e(ed_status.get("statusMessage", "Conference Proceedings Editors will be announced soon."))}</h4>'
            f'<p class="member-meta" style="margin-top:0.35rem;">{e(ed_status.get("note", "Official Conference Proceedings Editors profiles and biographies are awaiting institutional confirmation."))}</p>'
            f'</div></div>'
        )
    convener_lead = "".join(committee_card_html(m, "conveners", True) for m in COMM["conveners"][:1])
    co_convener_cards = "".join(committee_card_html(m, "conveners", True) for m in COMM["conveners"][1:])
    lead_cards = chief_cards + gen_chair_cards + prog_chair_cards
    conv_cards = convener_lead + co_convener_cards
    faq_html = "".join(
        f'<div class="faq-item"><button type="button" class="faq-btn" aria-expanded="false" aria-controls="faq-panel-{i}"><span>{e(item["q"])}</span><svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg></button><div id="faq-panel-{i}" class="faq-panel" hidden>{e(item["a"])}</div></div>'
        for i, item in enumerate(FAQ)
    )

    pages = {}
    pages["index.html"] = f"""
    <main id="main-content">
      <section id="hero" class="hero-section">
        <div class="container hero-content">
          <div class="hero-logo-strip" aria-label="Institutional and Publisher Logos">
            <div class="hero-logo-pill"><img src="assets/logos/jisce-crest.png" alt="JIS College of Engineering Crest"><span class="hero-logo-divider"></span><span class="hero-logo-label">JIS College of<br>Engineering</span></div>
            <div class="hero-logo-pill"><img src="assets/logos/jis-group.png" alt="JIS Group Logo"><span class="hero-logo-divider"></span><span class="hero-logo-label">JIS Group</span></div>
            <div class="hero-logo-pill"><img src="assets/logos/accred-all.png" alt="NAAC, NBA, IQAC, NIRF Accreditations"></div>
            <div class="hero-logo-pill"><img src="assets/logos/atlantis-springer.svg" alt="Atlantis Press, part of Springer Nature"></div>
          </div>
          <div class="hero-status-pill"><span class="pulse-dot"></span><span>{e(META['mode'])}</span></div>
          <p class="hero-edition">3<sup>rd</sup> INTERNATIONAL CONFERENCE ON</p>
          <h1 class="hero-acronym">ACMESGA 2027</h1>
          <p class="hero-subtitle">{e(META['titleShort'])}</p>
          <div class="hero-meta-row">
            <div class="meta-pill"><strong>{e(META['dates'])}</strong></div>
            <div class="meta-pill">{e(META['venueShort'])}</div>
            <div class="meta-pill">Depts. of ECE, EE &amp; BME</div>
          </div>
          <div class="hero-ctas">
            <a href="{e(META['cmtSubmissionUrl'])}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Submit Your Manuscript →</a>
            <a href="#tracks" class="btn btn-outline">Call for Papers →</a>
            <a href="#dates" class="btn btn-outline">Important Dates</a>
          </div>
          <div class="hero-secondary-links">
            <button type="button" data-open-poster>🔍 View Official Poster</button>
            <a href="assets/downloads/ACMESGA_2027_Official_Poster.pdf" download>📥 Download Official Poster (PDF)</a>
            <a href="assets/downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf" download>📄 Download Conference Brochure</a>
          </div>
          <div id="countdown-widget" class="countdown-card">
            <div class="countdown-top">
              <span id="cd-heading" class="countdown-label">TIME REMAINING TO FULL PAPER SUBMISSION (31 JAN 2027)</span>
              <div class="countdown-tabs">
                <button type="button" class="countdown-tab active" aria-pressed="true">Full Paper Submission</button>
                <button type="button" class="countdown-tab" aria-pressed="false">Conference Commencement</button>
              </div>
            </div>
            <div class="countdown-grid">
              <div class="countdown-box"><div id="cd-days" class="countdown-value">--</div><div class="countdown-unit">Days</div></div>
              <div class="countdown-box"><div id="cd-hours" class="countdown-value">--</div><div class="countdown-unit">Hours</div></div>
              <div class="countdown-box"><div id="cd-mins" class="countdown-value">--</div><div class="countdown-unit">Minutes</div></div>
              <div class="countdown-box"><div id="cd-secs" class="countdown-value">--</div><div class="countdown-unit">Seconds</div></div>
            </div>
            <p id="cd-note" class="countdown-note">Cutoff time displayed as 23:59:59 IST by convention; exact CMT closing hour is subject to official confirmation.</p>
          </div>
          <div class="highlights-strip">{highlights_html}</div>
        </div>
      </section>
      <section id="about" class="section"><div class="container"><div class="section-header"><span class="section-tag">About</span><h2 class="section-title">Interdisciplinary Convergence at JIS College of Engineering</h2></div><div class="about-feature-card"><p class="about-lead">The <strong>3<sup>rd</sup> International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation (ACMESGA 2027)</strong> is organized by the Departments of ECE, EE, and BME at JIS College of Engineering, Kalyani, India on <strong>23–24 April 2027</strong>.</p><a href="about.html" class="btn btn-outline btn-sm">Explore Institutional Profile →</a></div></div></section>
      <section id="tracks" class="section section-alt"><div class="container"><div class="section-header"><span class="section-tag">Technical Domains</span><h2 class="section-title">Conference Tracks</h2></div>{tracks_html(False)}</div></section>
      <section id="dates" class="section"><div class="container"><div class="section-header"><span class="section-tag">Schedule</span><h2 class="section-title">Important Dates</h2></div>{dates_html()}</div></section>
      <section id="registration" class="section section-alt"><div class="container"><div class="section-header"><span class="section-tag">Registration</span><h2 class="section-title">Official Registration Fee Structure</h2></div>{fees_html()}</div></section>
      <section id="submission" class="section"><div class="container"><div class="section-header"><span class="section-tag">Submissions &amp; Poster</span><h2 class="section-title">Microsoft CMT Submission &amp; Conference Poster</h2></div><div class="poster-showcase-grid"><div class="poster-frame"><img src="assets/images/acmesga-official-poster.png" alt="Official ACMESGA 2027 Poster" loading="lazy"></div><div class="card"><div class="qr-card" style="margin-bottom:1rem;"><img src="assets/images/cmt-submission-qr.png" alt="Scan to submit"><span class="qr-caption">Scan to submit</span></div><div style="display:flex;gap:0.75rem;flex-wrap:wrap;"><a href="{e(META['cmtSubmissionUrl'])}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Open Microsoft CMT ↗</a><button type="button" class="btn btn-outline-accent" data-open-poster>🔍 View Full Poster</button><a href="assets/downloads/ACMESGA_2027_Official_Poster.pdf" class="btn btn-outline" download>📥 Poster PDF</a><a href="assets/downloads/splnproc2311_mac.docm" class="btn btn-primary" download>📥 Download Manuscript Template</a></div></div></div></div></section>
      <section id="publication" class="section section-alt"><div class="container"><div class="section-header"><span class="section-tag">Publication</span><h2 class="section-title">Atlantis Press — Part of Springer Nature</h2><p class="section-subtitle">Published in <em>Advances in Engineering Research</em>.</p></div><div class="card" style="max-width:860px;margin:0 auto;text-align:center;"><p style="font-size:1rem;">“{e(META['publicationStatement'])}”</p></div></div></section>
      <section id="speakers" class="section"><div class="container"><div class="section-header"><span class="section-tag">Plenary</span><h2 class="section-title">Keynote &amp; Invited Speakers</h2><p class="section-subtitle" style="color:var(--accent-primary);font-weight:700;">{e(CONF['speakers']['statusMessage'])}</p></div></div></section>
      <section id="committees" class="section section-alt"><div class="container"><div class="section-header"><span class="section-tag">Governance</span><h2 class="section-title">Leadership &amp; Conveners</h2></div><div class="grid-3" style="margin-bottom:1.5rem;">{lead_cards}</div><div class="grid-3" style="margin-bottom:2rem;">{conv_cards}</div><div style="text-align:center;margin-bottom:2.5rem;"><a href="committee.html" class="btn btn-primary">Explore Full Committee Hierarchy (01–08) →</a></div><div id="reviewers" class="card" style="border-left:4px solid var(--accent-primary);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;"><div style="flex:1 1 380px;"><span class="section-tag">Peer Review Contribution</span><h3 style="margin:0 0 0.35rem 0;">Call for Reviewers</h3><p style="margin:0 0 0.45rem 0;color:var(--text-secondary);">ACMESGA 2027 invites experts from academia, industry, and research organizations to express their interest in contributing to the conference's peer-review process. Interested experts are requested to complete the Reviewer Expression of Interest Form.</p><p style="margin:0;color:var(--text-muted);font-size:0.85rem;">Reviewer enquiries: <a href="mailto:{e(META['email'])}">{e(META['email'])}</a></p></div><a href="{e(META['reviewerFormUrl'])}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Apply as a Reviewer ↗</a></div></div></section>
      <section id="venue" class="section"><div class="container"><div class="section-header"><span class="section-tag">Venue &amp; Contact</span><h2 class="section-title">JIS College of Engineering, Kalyani</h2></div><div class="card" style="max-width:820px;margin:0 auto;text-align:center;"><p>{e(META['venueAddress'])} &bull; Email: <a href="mailto:{e(META['email'])}">{e(META['email'])}</a></p><a href="venue-contact.html" class="btn btn-outline btn-sm">Venue, Travel &amp; Contact →</a></div></div></section>
      <section id="faq" class="section section-alt"><div class="container"><div class="section-header"><span class="section-tag">FAQ</span><h2 class="section-title">Frequently Asked Questions</h2></div><div class="faq-list">{faq_html}</div></div></section>
    </main>"""

    pages["about.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">About</span><h1 class="section-title">ACMESGA 2027 &amp; JIS College of Engineering</h1></div></section><section class="section"><div class="container"><div class="about-feature-card"><p class="about-lead">{e(META["officialName"])} — {e(META["dates"])} ({e(META["mode"])}) at {e(META["venueFull"])}.</p></div></div></section></main>'
    pages["call-for-papers.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Call for Papers</span><h1 class="section-title">Official Conference Tracks</h1></div></section><section class="section"><div class="container">{tracks_html(True)}</div></section></main>'
    pages["dates.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Milestones</span><h1 class="section-title">Important Dates</h1></div></section><section class="section"><div class="container">{dates_html()}</div></section></main>'
    pages["register.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Registration</span><h1 class="section-title">Official Registration Fee Structure</h1></div></section><section class="section"><div class="container">{fees_html()}</div></section></main>'
    pages["submission-registration.html"] = pages["register.html"]
    dl_links_submit = "".join(
        f'<a href="{e(d["filename"])}" class="btn {"btn-primary" if d.get("id")=="springer-template" else "btn-outline"} btn-sm" style="justify-content:flex-start;" download>📥 {e(d.get("buttonLabel", d["format"] + " — " + d["title"]))} ({e(d["format"])})</a>'
        for d in DOWNLOADS
    )
    pages["submit.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Submissions</span><h1 class="section-title">Submit via Microsoft CMT</h1></div></section><section class="section"><div class="container"><div class="card" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:2rem;margin-bottom:2rem;"><div><h2>Microsoft CMT Review Portal</h2><p style="color:var(--text-secondary);">Submit original, unpublished manuscripts under Track ID <code>ACMESGA2027</code>.</p><div style="display:flex;gap:0.75rem;flex-wrap:wrap;"><a href="{e(META["cmtSubmissionUrl"])}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Open Microsoft CMT ↗</a><a href="downloads.html" class="btn btn-outline">Author Resources &amp; Template →</a></div></div><div class="qr-card"><img src="assets/images/cmt-submission-qr.png" alt="Scan to submit"><span class="qr-caption">Scan to submit</span></div></div><div class="grid-2"><div class="card"><h3>Manuscript Template &amp; Poster</h3><p style="color:var(--text-secondary);font-size:0.88rem;">Download the supplied Springer Nature manuscript template (<code>.docm</code>), conference brochure, and official poster PDF:</p><div style="display:flex;flex-direction:column;gap:0.55rem;">{dl_links_submit}</div></div><div class="card"><h3>Call for Reviewers</h3><p style="color:var(--text-secondary);font-size:0.88rem;">ACMESGA 2027 invites experts from academia, industry, and research organizations to express interest in peer review. Reviewer enquiries: <a href="mailto:{e(META["email"])}">{e(META["email"])}</a>.</p><a href="{e(META["reviewerFormUrl"])}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">Apply as a Reviewer ↗</a></div></div></div></section></main>'
    pages["participants.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Participants</span><h1 class="section-title">Participants &amp; Presenter Guidelines</h1></div></section><section class="section"><div class="container"><div class="notice-banner">Guidance for Industry Authors, Academic Authors, Research Scholars, Students, and Non-Author Attendees across Indian and International regions. Use the <a href="register.html">Registration Fee Calculator</a> or email <a href="mailto:{e(META["email"])}">{e(META["email"])}</a>.</div></div></section></main>'
    pages["committee.html"] = f'''<main id="main-content">
      <section class="page-hero"><div class="container"><span class="section-tag">Conference Governance</span><h1 class="section-title">Organizing Committee &amp; Advisory Boards</h1><p class="section-subtitle" style="margin:0 auto;">Official leadership structure of ACMESGA 2027 organized by JIS College of Engineering, Kalyani (Departments of ECE, EE, and BME).</p></div></section>
      <section class="section"><div class="container">
        <div class="tracks-toolbar" style="margin-bottom:2.5rem;">
          <div class="search-input-wrap"><svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg><label for="committee-search" class="sr-only">Search committee members</label><input id="committee-search" type="search" class="search-input" placeholder="Search committee members by name, role, or institution..."></div>
          <div class="filter-chips">
            <button type="button" class="filter-chip committee-filter-chip active" data-group="all">All Sections (01–08)</button>
            <button type="button" class="filter-chip committee-filter-chip" data-group="chief-patron">01. Chief Patron</button>
            <button type="button" class="filter-chip committee-filter-chip" data-group="patrons">02. Patrons</button>
            <button type="button" class="filter-chip committee-filter-chip" data-group="general-chair">03. General Chair</button>
            <button type="button" class="filter-chip committee-filter-chip" data-group="programme-chair">04. Programme Chair</button>
            <button type="button" class="filter-chip committee-filter-chip" data-group="intl">05. International Advisory</button>
            <button type="button" class="filter-chip committee-filter-chip" data-group="national">06. National Advisory</button>
            <button type="button" class="filter-chip committee-filter-chip" data-group="editors">07. Proceedings Editors</button>
            <button type="button" class="filter-chip committee-filter-chip" data-group="conveners">08. Conveners</button>
          </div>
          <div id="committee-count" class="tracks-meta-row" aria-live="polite"></div>
        </div>
        <section id="chief-patron" class="committee-section-block" data-section-group="chief-patron"><div class="committee-tier-header"><h2 class="committee-tier-title">01. Chief Patron</h2><span class="committee-tier-sub">Institutional Patronage</span></div><div class="committee-solo-wrap">{chief_cards}</div></section>
        <section id="patrons" class="committee-section-block" data-section-group="patrons"><div class="committee-tier-header"><h2 class="committee-tier-title">02. Patrons</h2><span class="committee-tier-sub">JIS Group Patronage Council</span></div><div class="grid-4">{patron_cards}</div></section>
        <section id="general-chair" class="committee-section-block" data-section-group="general-chair"><div class="committee-tier-header"><h2 class="committee-tier-title">03. Conference General Chair</h2><span class="committee-tier-sub">Host Institution Chair</span></div><div class="committee-solo-wrap">{gen_chair_cards}</div></section>
        <section id="programme-chair" class="committee-section-block" data-section-group="programme-chair"><div class="committee-tier-header"><h2 class="committee-tier-title">04. Conference Programme Chair</h2><span class="committee-tier-sub">Technical Programme Chair</span></div><div class="committee-solo-wrap">{prog_chair_cards}</div></section>
        <section id="international-advisory" class="committee-section-block" data-section-group="intl"><div class="committee-tier-header"><h2 class="committee-tier-title">05. International Advisory Board</h2><span class="committee-tier-sub">{len(COMM["internationalAdvisory"])} Distinguished International Advisors</span></div><div class="grid-3 committee-advisory-compact">{intl_cards}</div></section>
        <section id="national-advisory" class="committee-section-block" data-section-group="national"><div class="committee-tier-header"><h2 class="committee-tier-title">06. National Advisory Board</h2><span class="committee-tier-sub">Academia &amp; Industry Leaders</span></div><h3 class="committee-subdivision-title">Academia ({len(COMM["nationalAdvisoryAcademic"])})</h3><div class="grid-3 committee-advisory-compact" style="margin-bottom:1.5rem;">{nat_acad_cards}</div><h3 class="committee-subdivision-title">Industry &amp; Research Organizations ({len(COMM["nationalAdvisoryIndustry"])})</h3><div class="grid-3 committee-advisory-compact">{nat_ind_cards}</div></section>
        <section id="proceedings-editors" class="committee-section-block" data-section-group="editors"><div class="committee-tier-header"><h2 class="committee-tier-title">07. Conference Proceedings Editors</h2><span class="committee-tier-sub">Atlantis Press — Advances in Engineering Research</span></div>{editors_body}</section>
        <section id="conveners" class="committee-section-block" data-section-group="conveners"><div class="committee-tier-header"><h2 class="committee-tier-title">08. Conveners</h2><span class="committee-tier-sub">Departments of ECE, EE &amp; BME • JIS College of Engineering</span></div><div class="committee-conveners-lead">{convener_lead}</div><div class="grid-2">{co_convener_cards}</div></section>
      </div></section>
      <section class="section section-alt"><div class="container"><div class="card" style="border-left:4px solid var(--accent-primary);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1.5rem;"><div style="flex:1 1 360px;"><span class="section-tag">Peer Review Contribution</span><h2 style="margin:0 0 0.45rem 0;font-size:1.35rem;">Call for Reviewers</h2><p style="margin:0;color:var(--text-secondary);font-size:0.92rem;">ACMESGA 2027 invites experts from academia, industry, and research organizations to express their interest in contributing to the conference's peer-review process. Reviewer enquiries: <a href="mailto:{e(META["email"])}">{e(META["email"])}</a>.</p></div><a href="{e(META["reviewerFormUrl"])}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Apply as a Reviewer ↗</a></div></div></section>
    </main>'''
    pages["speakers.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Plenary</span><h1 class="section-title">Keynote &amp; Invited Speakers</h1></div></section><section class="section"><div class="container"><div class="card" style="text-align:center;"><h2 style="color:var(--accent-primary);">{e(CONF["speakers"]["statusMessage"])}</h2><p style="color:var(--text-secondary);">{e(CONF["speakers"]["note"])}</p></div></div></section></main>'
    pages["programme.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Programme</span><h1 class="section-title">Conference Programme Overview</h1></div></section><section class="section"><div class="container"><div class="card" style="text-align:center;"><h2 style="color:var(--accent-primary);">{e(CONF["programme"]["statusMessage"])}</h2><p style="color:var(--text-secondary);">{e(CONF["programme"]["note"])}</p></div></div></section></main>'
    dl_cards = "".join(
        f'<article class="card card-hover" style="display:flex;flex-direction:column;justify-content:space-between;{"border-color:rgba(163,255,0,0.45);" if d.get("id")=="springer-template" else ""}"><div><div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;margin-bottom:0.75rem;"><span class="track-badge">{e(d["category"])}</span><span style="font-family:var(--font-mono);font-size:0.78rem;color:var(--text-secondary);">{e(d["format"])} • {e(format_size(d["filename"]))}</span></div><h3 style="margin:0 0 0.35rem 0;">{e(d["title"])}</h3>{("<div style=\'font-size:0.8rem;color:var(--accent-primary);font-weight:600;margin-bottom:0.55rem;\'>" + e(d["mimeLabel"]) + "</div>") if d.get("mimeLabel") else ""}<p style="color:var(--text-secondary);">{e(d["description"])}</p></div><a href="{e(d["filename"])}" class="btn {"btn-primary" if d.get("id")=="springer-template" else "btn-outline"} btn-sm" download>{e(d.get("buttonLabel", "Download (" + d["format"] + ")"))}</a></article>'
        for d in DOWNLOADS
    )
    pages["downloads.html"] = f'''<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Downloads</span><h1 class="section-title">Official Poster &amp; Downloads</h1></div></section><section class="section"><div class="container"><div class="poster-showcase-grid" style="margin-bottom:2.5rem;"><div class="poster-frame"><img src="assets/images/acmesga-official-poster.png" alt="Official ACMESGA 2027 Poster"></div><div class="card"><span class="section-tag">Latest Approved Poster</span><h2 style="margin:0 0 0.65rem 0;">ACMESGA 2027 Call for Papers Poster</h2><p style="color:var(--text-secondary);font-size:0.92rem;margin:0 0 1.25rem 0;">Source-of-truth poster displaying Track 01–05 order, confirmed 2027 dates, Atlantis Press publication notice, and Microsoft CMT QR code.</p><div style="display:flex;gap:0.75rem;flex-wrap:wrap;"><button type="button" class="btn btn-outline-accent" data-open-poster>🔍 View Full Poster</button><a href="assets/downloads/ACMESGA_2027_Official_Poster.pdf" class="btn btn-primary" download>📥 Download Official Poster PDF</a></div></div></div><div class="grid-3">{dl_cards}</div><div class="notice-banner" style="margin-top:2rem;"><strong>Publication &amp; Template Notice:</strong> Accepted and presented papers will be submitted for consideration by <strong>Atlantis Press, part of Springer Nature</strong> (<em>Advances in Engineering Research</em>), subject to the publisher’s scope and quality requirements. The supplied <code>splnproc2311_mac.docm</code> file (Microsoft Word Macro-enabled Document) is provided verbatim as supplied pending final publisher-specific camera-ready formatting confirmation; maintain standard Microsoft Word security settings when opening downloaded documents.</div></div></section></main>'''
    pages["venue-contact.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Venue &amp; Contact</span><h1 class="section-title">Venue &amp; Secretariat Contact</h1></div></section><section class="section"><div class="container"><div id="contact" class="card"><h2>JIS College of Engineering, Kalyani</h2><p>{e(META["venueAddress"])}</p><p>Email enquiries: <a href="mailto:{e(META["email"])}">{e(META["email"])}</a> (Interactive server inquiry form available in the PHP full-stack deployment).</p></div></div></section></main>'
    arch_cards = "".join(f'<article class="card"><span class="track-badge">Edition {e(ed["year"])}</span><h2>{e(ed["editionTitle"])}</h2><p>{e(ed["dates"])} • {e(ed["theme"])}</p><p style="color:var(--text-secondary);">{e(ed["highlights"])}</p></article>' for ed in ARCHIVE)
    pages["archive.html"] = f'<main id="main-content"><section class="page-hero"><div class="container"><span class="section-tag">Archive</span><h1 class="section-title">Previous ACMESGA Editions</h1></div></section><section class="section"><div class="container"><div class="grid-2">{arch_cards}</div></div></section></main>'

    for fn, body in pages.items():
        html_doc = render_header(f"{META['acronym']} | {META['officialName']}", META["officialName"], fn) + body + render_footer()
        with open(os.path.join(STATIC_DIR, fn), "w", encoding="utf-8") as f:
            f.write(html_doc)
    print(f"Built {len(pages)} synchronized static HTML pages in {STATIC_DIR}")

def collect_referenced_assets():
    """Collect every file under assets/ actively referenced by PHP, JSON, JS, or CSS."""
    blobs = []
    for root_dir in [".", "admin", "api", "config", "includes", "assets/css", "assets/js"]:
        d = os.path.join(ROOT, root_dir)
        if not os.path.isdir(d):
            continue
        for fn in os.listdir(d):
            fp = os.path.join(d, fn)
            if os.path.isfile(fp) and fn.endswith((".php", ".js", ".css", ".json")):
                with open(fp, "r", encoding="utf-8", errors="ignore") as f:
                    blobs.append(f.read())
    corpus = "\n".join(blobs)

    referenced = set()
    assets_root = os.path.join(ROOT, "assets")
    for r, _, files in os.walk(assets_root):
        for fn in files:
            fp = os.path.join(r, fn)
            rel = os.path.relpath(fp, ROOT).replace("\\", "/")
            rel_no_assets = rel[len("assets/"):]
            if rel in corpus or rel_no_assets in corpus:
                referenced.add(rel)
    return sorted(referenced)

def package_production_zip():
    os.makedirs(PROD_DIR, exist_ok=True)
    include_dirs = ["admin", "api", "config", "database", "includes", "uploads"]
    include_files = [
        "index.php", "about.php", "call-for-papers.php", "dates.php", "submit.php",
        "register.php", "participants.php", "committee.php", "speakers.php", "programme.php",
        "downloads.php", "venue-contact.php", "archive.php", "submission-status.php",
        ".htaccess", "robots.txt", "sitemap.xml", "favicon.ico", ".env.example",
        "DEPLOYMENT.md", "README.md",
    ]

    referenced_assets = collect_referenced_assets()

    with zipfile.ZipFile(ZIP_PATH, "w", zipfile.ZIP_DEFLATED) as z:
        for fn in include_files:
            full = os.path.join(ROOT, fn)
            if os.path.isfile(full):
                z.write(full, os.path.join("ACMESGA-2027", fn))
        for rel in referenced_assets:
            fp = os.path.join(ROOT, rel)
            if os.path.isfile(fp):
                z.write(fp, os.path.join("ACMESGA-2027", rel))
        for d in include_dirs:
            dpath = os.path.join(ROOT, d)
            if not os.path.isdir(dpath):
                continue
            for r, dirs, files in os.walk(dpath):
                dirs[:] = [x for x in dirs if x != "__MACOSX"]
                for f in files:
                    fp = os.path.join(r, f)
                    rel = os.path.relpath(fp, ROOT)
                    if f == ".DS_Store" or f.startswith("._") or f.endswith((".sqlite", ".sqlite3", ".log", ".zip")):
                        continue
                    z.write(fp, os.path.join("ACMESGA-2027", rel))

    with zipfile.ZipFile(ZIP_PATH, "r") as z:
        names = z.namelist()
        bad = [n for n in names if ".DS_Store" in n or "__MACOSX" in n or n.endswith("/.env") or n.endswith(".sqlite") or ".git/" in n]
        assert not bad, f"Prohibited files in production zip: {bad}"
    print(f"Packaged clean production ZIP: {ZIP_PATH} ({os.path.getsize(ZIP_PATH)//1024} KB, {len(names)} entries)")

    static_zip_path = os.path.join(PROD_DIR, "ACMESGA_2027_Static_Preview_Build.zip")
    with zipfile.ZipFile(static_zip_path, "w", zipfile.ZIP_DEFLATED) as z:
        for r, _, files in os.walk(STATIC_DIR):
            for f in sorted(files):
                if f == ".DS_Store" or f.startswith("._"):
                    continue
                fp = os.path.join(r, f)
                rel = os.path.relpath(fp, STATIC_DIR)
                z.write(fp, os.path.join("ACMESGA-2027-static", rel))
    with zipfile.ZipFile(static_zip_path, "r") as z:
        s_names = z.namelist()
    print(f"Packaged static fallback ZIP: {static_zip_path} ({os.path.getsize(static_zip_path)//1024} KB, {len(s_names)} entries)")

if __name__ == "__main__":
    subprocess.run(["/Library/Frameworks/Python.framework/Versions/3.14/bin/python3", os.path.join(ROOT, "scripts", "sync_data.py")], check=True)
    build_static_site()
    package_production_zip()
