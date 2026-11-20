#!/usr/bin/env python3
import urllib.request
import ssl
import re

ctx = ssl._create_unverified_context()
headers = {"User-Agent": "Mozilla/5.0"}

def search_jis():
    # Let's search across common pages on jiscollege.ac.in
    pages = [
        "https://www.jiscollege.ac.in/ee/",
        "https://www.jiscollege.ac.in/bme/",
        "https://www.jiscollege.ac.in/department-ee.php",
        "https://www.jiscollege.ac.in/department-bme.php",
        "https://www.jiscollege.ac.in/academic-council.php",
        "https://www.jiscollege.ac.in/board-of-studies.php",
        "https://www.jiscollege.ac.in/iqac-members.php",
        "https://www.jiscollege.ac.in/governance.php"
    ]
    for p in pages:
        try:
            req = urllib.request.Request(p, headers=headers)
            with urllib.request.urlopen(req, timeout=5, context=ctx) as r:
                html = r.read().decode('utf-8', errors='ignore')
                for name in ["Alok", "Karabi"]:
                    if name.lower() in html.lower():
                        print(f"Found {name} on {p}")
                        # find nearby img
                        lines = html.split('\n')
                        for idx, line in enumerate(lines):
                            if name.lower() in line.lower():
                                context = "\n".join(lines[max(0, idx-5):min(len(lines), idx+6)])
                                imgs = re.findall(r'<img[^>]+src=["\']([^"\'>]+)["\']', context)
                                if imgs:
                                    print(f"  Near img: {imgs}")
        except Exception as e:
            pass

if __name__ == "__main__":
    search_jis()
