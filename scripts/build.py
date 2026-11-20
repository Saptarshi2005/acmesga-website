#!/usr/bin/env python3
"""
ACMESGA 2K27 - Automated Build & Validation Engine
Validates links, images, generates production bundles (root & /ACMESGA/ subdirectory),
and packages deployment archives for the JIS College of Engineering web team.
"""

import os
import re
import shutil
import zipfile

WORKSPACE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DIST_DIR = os.path.join(WORKSPACE_DIR, "build")
PAGES = [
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

print("=" * 60)
print("ACMESGA 2K27 - Production Static Site Builder")
print("=" * 60)

# Step 1: Link & Asset Validation
print("\n[1/4] Auditing internal link and asset integrity...")
issues_found = 0

for page in PAGES:
    page_path = os.path.join(WORKSPACE_DIR, page)
    if not os.path.exists(page_path):
        print(f"  [ERROR] Missing page: {page}")
        issues_found += 1
        continue
    
    with open(page_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Check internal links
    links = re.findall(r'href=["\']([^"\']+)["\']', content)
    for link in links:
        if link.startswith("http") or link.startswith("#") or link.startswith("mailto:") or link.startswith("tel:"):
            continue
        # Split anchor
        clean_link = link.split('#')[0]
        if not clean_link:
            continue
        target_path = os.path.join(WORKSPACE_DIR, clean_link)
        if not os.path.exists(target_path):
            print(f"  [BROKEN LINK in {page}] -> {clean_link}")
            issues_found += 1

    # Check images & scripts
    srcs = re.findall(r'src=["\']([^"\']+)["\']', content)
    for src in srcs:
        if src.startswith("http"):
            continue
        target_path = os.path.join(WORKSPACE_DIR, src)
        if not os.path.exists(target_path):
            print(f"  [BROKEN ASSET in {page}] -> {src}")
            issues_found += 1

if issues_found == 0:
    print("  [SUCCESS] All internal links, stylesheets, scripts, and media assets verified perfectly.")
else:
    print(f"  [WARNING] Found {issues_found} potential asset inconsistencies.")

# Step 2: Preparing Portable Production Build Directory
print("\n[2/4] Assembling portable static build in build/ ...")
if os.path.exists(DIST_DIR):
    shutil.rmtree(DIST_DIR)
os.makedirs(DIST_DIR, exist_ok=True)

# Copy HTML pages
for page in PAGES:
    shutil.copy(os.path.join(WORKSPACE_DIR, page), os.path.join(DIST_DIR, page))

# Copy assets
shutil.copytree(os.path.join(WORKSPACE_DIR, "assets"), os.path.join(DIST_DIR, "assets"))

# Step 3: Generating Web Server Configuration & Redirect Rules (.htaccess & nginx)
print("\n[3/4] Generating Apache .htaccess and Nginx configuration with legacy redirects...")

htaccess_content = """# ACMESGA 2K27 Apache Configuration
# JIS College of Engineering Server Directives

RewriteEngine On
RewriteBase /ACMESGA/

# Security Headers
<IfModule mod_headers.c>
  Header set X-Content-Type-Options "nosniff"
  Header set X-Frame-Options "SAMEORIGIN"
  Header set X-XSS-Protection "1; mode=block"
  Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Gzip Compression for Fast Page Delivery
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json image/svg+xml
</IfModule>

# Browser Caching
<IfModule mod_expires.c>
  ExpiresActive On
  ExpiresByType image/svg+xml "access plus 1 month"
  ExpiresByType text/css "access plus 1 week"
  ExpiresByType application/javascript "access plus 1 week"
  ExpiresByType application/pdf "access plus 1 month"
</IfModule>

# Legacy URL 301 Permanent Redirects
# Map old pages to new 2027 deep links
RewriteRule ^index\\.php$ index.html [R=301,L]
RewriteRule ^about\\.php$ about.html [R=301,L]
RewriteRule ^cfp\\.php$ call-for-papers.html [R=301,L]
RewriteRule ^dates\\.php$ dates.html [R=301,L]
RewriteRule ^registration\\.php$ submission-registration.html [R=301,L]
RewriteRule ^committee\\.php$ committee.html [R=301,L]
RewriteRule ^contact\\.php$ venue-contact.html [R=301,L]
RewriteRule ^brochure\\.pdf$ assets/downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf [R=301,L]
"""

with open(os.path.join(DIST_DIR, ".htaccess"), "w") as f:
    f.write(htaccess_content)

nginx_content = """# ACMESGA 2K27 Nginx Configuration Snippet
# Host in /ACMESGA/ location block on JIS College Web Server

location /ACMESGA/ {
    alias /var/www/html/ACMESGA/;
    index index.html;
    try_files $uri $uri/ /ACMESGA/index.html;

    # Gzip Compression
    gzip on;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml image/svg+xml;

    # Legacy Redirects
    rewrite ^/ACMESGA/index\\.php$ /ACMESGA/index.html permanent;
    rewrite ^/ACMESGA/cfp\\.php$ /ACMESGA/call-for-papers.html permanent;
    rewrite ^/ACMESGA/dates\\.php$ /ACMESGA/dates.html permanent;
    rewrite ^/ACMESGA/registration\\.php$ /ACMESGA/submission-registration.html permanent;
    rewrite ^/ACMESGA/committee\\.php$ /ACMESGA/committee.html permanent;
    rewrite ^/ACMESGA/contact\\.php$ /ACMESGA/venue-contact.html permanent;
}
"""

with open(os.path.join(DIST_DIR, "nginx.conf"), "w") as f:
    f.write(nginx_content)

# Step 4: Packaging Deployment Zip Archive
print("\n[4/4] Creating deployment zip archive for JISCE Web Team...")
shutil.copy(os.path.join(WORKSPACE_DIR, "DEPLOYMENT.md"), os.path.join(DIST_DIR, "DEPLOYMENT.md"))
if os.path.exists(os.path.join(WORKSPACE_DIR, "favicon.ico")):
    shutil.copy(os.path.join(WORKSPACE_DIR, "favicon.ico"), os.path.join(DIST_DIR, "favicon.ico"))

zip_filename = os.path.join(WORKSPACE_DIR, "ACMESGA_2027_Website_Production_Build.zip")
hosting_zip = os.path.join(WORKSPACE_DIR, "ACMESGA_2027_Hosting_Package.zip")

for out_zip in [zip_filename, hosting_zip]:
    with zipfile.ZipFile(out_zip, 'w', zipfile.ZIP_DEFLATED) as z:
        for root, dirs, files in os.walk(DIST_DIR):
            for file in files:
                file_path = os.path.join(root, file)
                arcname = os.path.relpath(file_path, DIST_DIR)
                z.write(file_path, os.path.join("ACMESGA", arcname))
    print(f"  [SUCCESS] Deployment package created: {os.path.basename(out_zip)} ({os.path.getsize(out_zip) // 1024} KB)")

print("\nBuild completed successfully!")
"""
"""
