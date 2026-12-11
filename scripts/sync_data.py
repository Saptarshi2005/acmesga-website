#!/usr/bin/env python3
"""
Synchronize config/conference.json -> assets/js/conference-data.js
Ensures 100% data parity across PHP backend, static HTML pages, and interactive JS widgets.
"""
import json
import os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
JSON_PATH = os.path.join(ROOT, "config", "conference.json")
JS_PATH = os.path.join(ROOT, "assets", "js", "conference-data.js")

with open(JSON_PATH, "r", encoding="utf-8") as f:
    data = json.load(f)

js_content = (
    "/**\n"
    " * ACMESGA 2027 - Centralized Conference Data Store\n"
    " * Auto-generated from config/conference.json via scripts/sync_data.py\n"
    " */\n"
    "const CONFERENCE_DATA = " + json.dumps(data, indent=2, ensure_ascii=False) + ";\n\n"
    "if (typeof window !== 'undefined') {\n"
    "  window.CONFERENCE_DATA = CONFERENCE_DATA;\n"
    "}\n"
)

with open(JS_PATH, "w", encoding="utf-8") as f:
    f.write(js_content)

print(f"Synchronized {JS_PATH} from {JSON_PATH} ({len(js_content)} bytes)")
