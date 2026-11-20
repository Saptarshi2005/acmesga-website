#!/usr/bin/env python3
"""
ACMESGA 2K27 - Full-Stack XAMPP Deployment & Validation Engine
Packages all PHP scripts, database schemas, dynamic APIs, admin portal,
upload repositories, and static assets for running in XAMPP or production LAMP/LEMP.
"""

import os
import shutil
import zipfile

WORKSPACE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
BUILD_DIR = os.path.join(WORKSPACE_DIR, "build_fullstack")
ZIP_OUTPUT = os.path.join(WORKSPACE_DIR, "ACMESGA_2027_FullStack_XAMPP_Build.zip")

print("=" * 65)
print("ACMESGA 2K27 - Full-Stack XAMPP Package Assembler")
print("=" * 65)

if os.path.exists(BUILD_DIR):
    shutil.rmtree(BUILD_DIR)
os.makedirs(BUILD_DIR, exist_ok=True)

# Copy core directories
directories_to_copy = [
    "admin",
    "api",
    "assets",
    "config",
    "database",
    "docs",
    "includes"
]

for d in directories_to_copy:
    src = os.path.join(WORKSPACE_DIR, d)
    dest = os.path.join(BUILD_DIR, d)
    if os.path.exists(src):
        shutil.copytree(src, dest)
        print(f"  ✓ Copied {d}/")

# Ensure upload directories exist and have proper empty .gitkeep / index.html protection
upload_dirs = [
    os.path.join(BUILD_DIR, "uploads", "manuscripts"),
    os.path.join(BUILD_DIR, "uploads", "receipts")
]
for ud in upload_dirs:
    os.makedirs(ud, exist_ok=True)
    # Add index.html to prevent directory listing
    with open(os.path.join(ud, "index.html"), "w") as f:
        f.write("<!DOCTYPE html><html><head><title>Access Forbidden</title></head><body><h3>Access Forbidden</h3></body></html>")
print("  ✓ Created secure uploads/ directories with index guards")

# Copy PHP root files
for root, _, files in os.walk(WORKSPACE_DIR):
    if root == WORKSPACE_DIR:
        for f in files:
            if f.endswith(".php") or f.endswith(".html") or f.endswith(".md") or f.endswith(".ico") or f == ".htaccess":
                shutil.copy(os.path.join(WORKSPACE_DIR, f), os.path.join(BUILD_DIR, f))
                print(f"  ✓ Included root file: {f}")

# Package into zip
print(f"\nCompressing into {os.path.basename(ZIP_OUTPUT)}...")
with zipfile.ZipFile(ZIP_OUTPUT, 'w', zipfile.ZIP_DEFLATED) as z:
    for root, dirs, files in os.walk(BUILD_DIR):
        for file in files:
            file_path = os.path.join(root, file)
            arcname = os.path.relpath(file_path, BUILD_DIR)
            z.write(file_path, os.path.join("ACMESGA", arcname))

zip_size_kb = os.path.getsize(ZIP_OUTPUT) // 1024
print(f"  ✓ Package created successfully: {os.path.basename(ZIP_OUTPUT)} ({zip_size_kb} KB)")
print("=" * 65)
