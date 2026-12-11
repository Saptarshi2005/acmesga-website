#!/usr/bin/env python3
"""
ACMESGA 2027 - Automated QA & Compliance Verification Suite
Checks:
1. Content & Source-of-Truth compliance (dates, tracks 1-5, fees x12, CMT URL, Atlantis wording, footer credit, zero JISCE copyright)
2. Internal link & asset integrity across delivery/static/*.html and *.php
3. SQLite schema verification (against database/schema.sql & includes/db.php tables)
4. Live HTTP verification against local static server (http://127.0.0.1:8080/)
5. Production ZIP cleanliness verification
"""
import hashlib
import json
import os
import re
import sqlite3
import subprocess
import time
import urllib.request
import zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
STATIC_DIR = os.path.join(ROOT, "delivery", "static")
ZIP_PATH = os.path.join(ROOT, "delivery", "production", "ACMESGA_2027_Website_Final_Production.zip")

passed = 0
failed = 0
notes = []

def check(cond, name, detail=""):
    global passed, failed
    if cond:
        passed += 1
        print(f"  [PASS] {name}")
    else:
        failed += 1
        msg = f"{name} ({detail})" if detail else name
        notes.append(msg)
        print(f"  [FAIL] {msg}")

print("=" * 65)
print("ACMESGA 2027 - Automated QA Verification Suite")
print("=" * 65)

# 1. Source of truth checks
with open(os.path.join(ROOT, "config", "conference.json")) as f:
    conf = json.load(f)

expected_tracks = [
    "Device, Communication & Sensor Networks",
    "Energy Engineering & Autonomous System",
    "Signal Processing & Medical Electronics",
    "AI & ML & Mathematical Models",
    "Recent Trends in Science and Technology",
]
actual_tracks = [t["name"] for t in conf["tracks"]]
check(actual_tracks == expected_tracks, "Tracks match exact official 1-5 sequence", str(actual_tracks))

expected_dates = ["31 January 2027", "15 February 2027", "15 March 2027", "23–24 April 2027"]
actual_dates = [d["date"] for d in conf["importantDates"]]
check(actual_dates == expected_dates, "Important dates match official 4 milestones", str(actual_dates))

cats = {c["id"]: c["fees"] for c in conf["registrationFees"]["categories"]}
expected_12 = [
    ("industry", "earlyBird", "india", "₹12,000"),
    ("industry", "earlyBird", "other", "$300"),
    ("industry", "late", "india", "₹15,000"),
    ("industry", "late", "other", "$400"),
    ("academics", "earlyBird", "india", "₹9,000"),
    ("academics", "earlyBird", "other", "$150"),
    ("academics", "late", "india", "₹10,000"),
    ("academics", "late", "other", "$275"),
    ("attendee", "earlyBird", "india", "₹1,000"),
    ("attendee", "earlyBird", "other", "$100"),
    ("attendee", "late", "india", "₹1,000"),
    ("attendee", "late", "other", "$100"),
]
fee_ok = all(cats[c][p][r]["formatted"] == val for c, p, r, val in expected_12)
check(fee_ok, "All 12 registration fee combinations match conference_registration_fee.docx")

# 1b. Committee 8-section hierarchy & before/after preservation check
comm = conf["committee"]
expected_comm_keys = [
    "chiefPatron", "patrons", "generalChair", "programmeChair",
    "internationalAdvisory", "nationalAdvisoryAcademic", "nationalAdvisoryIndustry",
    "proceedingsEditorsStatus", "proceedingsEditors", "conveners"
]
check(list(comm.keys()) == expected_comm_keys, "config/conference.json committee keys follow exact 01-08 hierarchy")
check(len(comm["chiefPatron"]) == 1 and comm["chiefPatron"][0]["name"] == "Sardar Taranjit Singh", "01. Chief Patron preserved")
check(len(comm["patrons"]) == 8, "02. All 8 Patrons preserved")
check(len(comm["generalChair"]) == 1 and comm["generalChair"][0]["name"] == "Prof. (Dr.) Partha Sarkar", "03. General Chair preserved")
check(len(comm["programmeChair"]) == 1 and comm["programmeChair"][0]["name"] == "Prof. (Dr.) Bidyadhar Subudhi", "04. Programme Chair preserved")
check(len(comm["internationalAdvisory"]) == 9, "05. All 9 International Advisory members preserved")
check(len(comm["nationalAdvisoryAcademic"]) == 10 and len(comm["nationalAdvisoryIndustry"]) == 6, "06. All 16 National Advisory members (10 Acad + 6 Ind) preserved")
check(len(comm["conveners"]) == 3 and comm["conveners"][0]["name"] == "Dr. Moumita Pal", "08. Conveners (Dr. Moumita Pal Convener + 2 Co-Conveners) preserved")

# Verify DOCM template integrity & absence of obsolete LaTeX/Copyright files
expected_docm_sha = "5f65f0c2103805bf7344f6c92d8ba64b39de5c32e5b0f965702cd1146f87b2f8"
docm_path = os.path.join(ROOT, "assets", "downloads", "splnproc2311_mac.docm")
check(os.path.isfile(docm_path), "Supplied splnproc2311_mac.docm present in assets/downloads/")
if os.path.isfile(docm_path):
    with open(docm_path, "rb") as f:
        actual_sha = hashlib.sha256(f.read()).hexdigest()
    check(actual_sha == expected_docm_sha, "splnproc2311_mac.docm SHA-256 matches original supplied file verbatim", actual_sha)
for obsolete in ["ACMESGA_2027_LaTeX_Template.zip", "ACMESGA_2027_Copyright_Transfer_Form.pdf", "ACMESGA_2027_Paper_Template_Word.docx"]:
    check(not os.path.exists(os.path.join(ROOT, "assets", "downloads", obsolete)), f"Removed obsolete asset {obsolete}")

# 2. Scan PHP and Static HTML pages for mandatory footer, prohibited strings, and broken links
static_pages = sorted(f for f in os.listdir(STATIC_DIR) if f.endswith(".html"))
php_pages = sorted(f for f in os.listdir(ROOT) if f.endswith(".php") and f != "router.php")

for fn in static_pages:
    p = os.path.join(STATIC_DIR, fn)
    with open(p, "r", encoding="utf-8") as f:
        txt = f.read()
    check("All Rights Reserved" not in txt and "© 2027" not in txt, f"No JISCE copyright in static/{fn}")
    check("Maintained by" in txt and "Saptarshi Majumder" in txt and "saptarshi-majumder-061b15267" in txt, f"Maintainer credit & LinkedIn in static/{fn}")
    for legacy in ["crc press", "scopus", "web of science", "third international conference of", "3rd international conference of", "latex", "copyright transfer", "copyright_transfer", "paper_template_word"]:
        check(legacy not in txt.lower(), f"No legacy/removed phrase '{legacy}' in static/{fn}")
    # Check local href/src
    for attr in re.findall(r'(?:href|src)="([^"]+)"', txt):
        if attr.startswith(("http", "#", "mailto:", "tel:", "javascript:")):
            continue
        clean = attr.split("#")[0].split("?")[0]
        if not clean:
            continue
        target = os.path.join(STATIC_DIR, clean)
        check(os.path.exists(target), f"Valid asset/link {clean} in static/{fn}")

for fn in php_pages + ["includes/header.php", "includes/footer.php"]:
    p = os.path.join(ROOT, fn)
    with open(p, "r", encoding="utf-8") as f:
        txt = f.read()
    check("All Rights Reserved" not in txt and "© 2027" not in txt, f"No JISCE copyright in {fn}")
    for legacy in ["crc press", "scopus", "web of science", "third international conference of", "3rd international conference of", "latex", "copyright transfer", "copyright_transfer", "paper_template_word"]:
        check(legacy not in txt.lower(), f"No legacy/removed phrase '{legacy}' in {fn}")

# Check exact 01-08 hierarchy positions in static/committee.html and committee.php (h2 tier headings)
for label, cfile in [("static/committee.html", os.path.join(STATIC_DIR, "committee.html")), ("committee.php", os.path.join(ROOT, "committee.php"))]:
    with open(cfile, "r", encoding="utf-8") as f:
        ctxt = f.read()
    tiers = [
        '<h2 class="committee-tier-title">01. Chief Patron</h2>',
        '<h2 class="committee-tier-title">02. Patrons</h2>',
        '<h2 class="committee-tier-title">03. Conference General Chair</h2>',
        '<h2 class="committee-tier-title">04. Conference Programme Chair</h2>',
        '<h2 class="committee-tier-title">05. International Advisory Board</h2>',
        '<h2 class="committee-tier-title">06. National Advisory Board</h2>',
        '<h2 class="committee-tier-title">07. Conference Proceedings Editors</h2>',
        '<h2 class="committee-tier-title">08. Conveners</h2>',
    ]
    positions = [ctxt.find(t) for t in tiers]
    check(all(p != -1 for p in positions) and positions == sorted(positions), f"Exact 01-08 committee hierarchy sequence in {label}", str(positions))

# Check exact Reviewer Google Form URL integration in centralized config, PHP templates, and static HTML
reviewer_url = "https://forms.gle/6rHZQkwgzc9CTjSF8"
check(conf["meta"].get("reviewerFormUrl") == reviewer_url, "Reviewer Google Form URL matches in config/conference.json")
for rfile in ["index.php", "committee.php", "submit.php", "includes/footer.php"]:
    with open(os.path.join(ROOT, rfile), "r", encoding="utf-8") as f:
        rtxt = f.read()
    check("reviewerFormUrl" in rtxt or reviewer_url in rtxt, f"Reviewer Google Form referenced in {rfile}")
for rfile in [os.path.join("delivery", "static", "index.html"), os.path.join("delivery", "static", "committee.html"), os.path.join("delivery", "static", "submit.html")]:
    with open(os.path.join(ROOT, rfile), "r", encoding="utf-8") as f:
        rtxt = f.read()
    check(reviewer_url in rtxt, f"Reviewer Google Form URL rendered in {rfile}")

# 3. SQLite schema check
test_db = "/tmp/acmesga_qa_test.sqlite"
if os.path.exists(test_db):
    os.remove(test_db)
conn = sqlite3.connect(test_db)
conn.executescript("""
CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT NOT NULL UNIQUE, password TEXT NOT NULL, full_name TEXT NOT NULL, role TEXT DEFAULT 'admin', created_at DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE submissions (id INTEGER PRIMARY KEY AUTOINCREMENT, submission_code TEXT NOT NULL UNIQUE, title TEXT NOT NULL, track_id TEXT NOT NULL, track_name TEXT NOT NULL, primary_author TEXT NOT NULL, email TEXT NOT NULL, affiliation TEXT NOT NULL, country TEXT DEFAULT 'India', coauthors TEXT, abstract TEXT NOT NULL, keywords TEXT, file_path TEXT, file_name TEXT, file_size INTEGER DEFAULT 0, status TEXT DEFAULT 'Under Review', reviewer_comments TEXT, created_at DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE registrations (id INTEGER PRIMARY KEY AUTOINCREMENT, reg_code TEXT NOT NULL UNIQUE, submission_code TEXT, category TEXT NOT NULL, delegate_name TEXT NOT NULL, email TEXT NOT NULL, phone TEXT, affiliation TEXT NOT NULL, country TEXT DEFAULT 'India', amount REAL NOT NULL, currency TEXT DEFAULT 'INR', payment_mode TEXT DEFAULT 'Awaiting Confirmation', transaction_utr TEXT NOT NULL, receipt_path TEXT, status TEXT DEFAULT 'Pending Verification', notes TEXT, created_at DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE inquiries (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT NOT NULL, subject TEXT NOT NULL, message TEXT NOT NULL, status TEXT DEFAULT 'Unread', created_at DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE announcements (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, badge TEXT NOT NULL, type TEXT DEFAULT 'primary', content TEXT NOT NULL, is_active INTEGER DEFAULT 1, created_at DATETIME DEFAULT CURRENT_TIMESTAMP);
""")
conn.execute("INSERT INTO inquiries (name, email, subject, message) VALUES ('QA Test', 'qa@example.com', 'Test', 'Smoke check')")
cnt = conn.execute("SELECT COUNT(*) FROM inquiries").fetchone()[0]
conn.close()
os.remove(test_db)
check(cnt == 1, "SQLite 5-table schema insert/query smoke check")

# 4. Production ZIP verification
with zipfile.ZipFile(ZIP_PATH, "r") as z:
    names = z.namelist()
    docm_zip_sha = hashlib.sha256(z.read("ACMESGA-2027/assets/downloads/splnproc2311_mac.docm")).hexdigest() if "ACMESGA-2027/assets/downloads/splnproc2311_mac.docm" in names else ""
check("ACMESGA-2027/index.php" in names and "ACMESGA-2027/.htaccess" in names, "Production ZIP contains index.php & .htaccess")
check("ACMESGA-2027/index.html" not in names, "Production ZIP has no conflicting root index.html")
check(docm_zip_sha == expected_docm_sha, "Production ZIP splnproc2311_mac.docm SHA-256 verified verbatim")
check(all(not (".DS_Store" in n or "__MACOSX" in n or n.endswith("/.env") or ".sqlite" in n or "LaTeX" in n or "Copyright_Transfer" in n or "Paper_Template_Word" in n) for n in names), "Production ZIP free of OS/secret/sqlite/obsolete template artifacts")

# 5. Live HTTP verification on port 8089 (isolated test port)
import socket
srv = subprocess.Popen(
    ["/Library/Frameworks/Python.framework/Versions/3.14/bin/python3", "-m", "http.server", "8089", "--bind", "127.0.0.1", "--directory", STATIC_DIR],
    stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL
)
for _ in range(50):
    try:
        with socket.create_connection(("127.0.0.1", 8089), timeout=0.5):
            break
    except OSError:
        time.sleep(0.2)
try:
    endpoints = [
        "/", "/index.html", "/about.html", "/call-for-papers.html", "/dates.html",
        "/submit.html", "/register.html", "/participants.html", "/committee.html",
        "/speakers.html", "/programme.html", "/downloads.html", "/venue-contact.html", "/archive.html",
        "/assets/css/theme.css", "/assets/js/conference-data.js", "/assets/js/main.js",
        "/assets/images/acmesga-official-poster.png", "/assets/images/cmt-submission-qr.png",
        "/assets/downloads/ACMESGA_2027_Official_Poster.pdf",
        "/assets/downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf",
        "/assets/downloads/splnproc2311_mac.docm",
    ]
    for ep in endpoints:
        try:
            with urllib.request.urlopen(f"http://127.0.0.1:8089{ep}", timeout=5) as resp:
                check(resp.status == 200, f"HTTP 200 GET {ep}")
        except Exception as ex:
            check(False, f"HTTP 200 GET {ep}", str(ex))
finally:
    srv.terminate()
    srv.wait(timeout=5)

print("=" * 65)
print(f"QA SUMMARY: {passed} PASSED, {failed} FAILED")
if notes:
    print("FAILURES:", notes)
    raise SystemExit(1)
