#!/usr/bin/env python3
"""
Downloads and standardizes committee portraits from verified official university and college profiles.
"""
import os
import urllib.request
import ssl
from PIL import Image

ctx = ssl._create_unverified_context()
headers = {
    "User-Agent": "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36",
    "Accept": "image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8"
}

OUTPUT_DIR = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "assets", "images", "committee")
os.makedirs(OUTPUT_DIR, exist_ok=True)

PORTRAITS = {
    "patron-taranjit.jpg": {
        "url": "https://jisuniversity.ac.in/images/chancellor.jpg",
        "name": "Sardar Taranjit Singh",
        "crop": (220, 0, 1053, 833) # official chancellor portrait from JIS University portal
    },
    "chair-partha.jpg": {
        "url": "https://www.jiscollege.ac.in/assets/images/principal-full.png",
        "name": "Prof. (Dr.) Partha Sarkar",
        "crop": (40, 20, 600, 580)
    },
    "convener-moumita.jpg": {
        "url": "https://www.jiscollege.ac.in/ece/assets/images/hod-desk.jpg",
        "name": "Dr. Moumita Pal",
        "crop": None
    },
    "advisory-grandi.jpg": {
        "url": "http://www.die.ing.unibo.it/pers/grandi/gab2003.jpg",
        "name": "Prof. Dr. Gabriele Grandi",
        "crop": None
    },
    "advisory-munk-nielsen.jpg": {
        "url": "https://vbn.aau.dk/files-asset/716263630/StigMunk-Nielsen.jpg",
        "name": "Prof. Dr. Stig Munk-Nielsen",
        "crop": None
    },
    "advisory-wang.jpg": {
        "url": "https://personal.ntu.edu.sg/elpwang/nef_title_files/image003.png",
        "name": "Prof. Dr. Wang Lipo",
        "crop": None
    },
    "advisory-infield.jpg": {
        "url": "https://pureportal.strath.ac.uk/files-asset/38495546/David_Infield_cib07196.jpg?w=400",
        "name": "Prof. Dr. David Infield",
        "crop": None
    },
    "advisory-montanari.jpg": {
        "url": "https://www.royce.ac.uk/wp-content/uploads/2023/11/Barbara-Montanari-800x800.jpeg",
        "name": "Prof. Dr. Barbara Montanari",
        "crop": None
    },
    "advisory-zurek.jpg": {
        "url": "https://i1.rgstatic.net/ii/profile.image/1121107478347778-1644304260955_Q512/Marta-Zurek-Oleszek.jpg",
        "name": "Prof. Dr. Marta Zurek-Mortka",
        "crop": None
    },
    "advisory-mallick.jpg": {
        "url": "https://vit.ac.in/wp-content/uploads/2025/06/PROVC-VLR-833x1024.webp",
        "name": "Prof. (Dr.) Partha Sarathi Mallick",
        "crop": None
    },
    "advisory-sadhu.jpg": {
        "url": "https://www.iitism.ac.in/storage/FacultyDetails/IMG_17700413586980b00ee15de.jpg",
        "name": "Prof. (Dr.) P. K. Sadhu",
        "crop": None
    },
    "advisory-rajan.jpg": {
        "url": "https://home.iitm.ac.in/aarajan/images/rajan2.jpg",
        "name": "Prof. (Dr.) Arockia Rajan A",
        "crop": None
    },
    "advisory-de.jpg": {
        "url": "https://www.iiserkol.ac.in/web/assets/images/facultyImage/1761119446_p_de.jpg",
        "name": "Prof. (Dr.) Priyadarsi De",
        "crop": None
    },
    "advisory-nayak-kaushik.jpg": {
        "url": "https://people.iith.ac.in/knayak/images/KN_U1.png",
        "name": "Prof. (Dr.) Kaushik Nayak",
        "crop": None
    },
    "advisory-sarkar-angsuman.jpg": {
        "url": "https://loop.frontiersin.org/images/profile/1318391/203",
        "name": "Prof. (Dr.) Angsuman Sarkar",
        "crop": None
    }
}

def standardize_image(in_path, out_path, crop=None, size=(320, 320)):
    im = Image.open(in_path)
    if im.mode in ("RGBA", "P"):
        im = im.convert("RGB")
    
    if crop:
        im = im.crop(crop)
    
    # Square crop from center if not already square
    w, h = im.size
    min_dim = min(w, h)
    left = (w - min_dim) // 2
    top = (h - min_dim) // 2
    im = im.crop((left, top, left + min_dim, top + min_dim))
    
    im = im.resize(size, Image.Resampling.LANCZOS)
    im.save(out_path, "JPEG", quality=92, optimize=True)
    print(f"  ✓ Standardized {os.path.basename(out_path)}: {size[0]}x{size[1]}px")

def main():
    print("Downloading and standardizing verified committee portraits...")
    tmp_dir = "/tmp/committee_raw"
    os.makedirs(tmp_dir, exist_ok=True)
    
    for filename, info in PORTRAITS.items():
        raw_path = os.path.join(tmp_dir, filename)
        out_path = os.path.join(OUTPUT_DIR, filename)
        
        # Check if already in /tmp/
        local_src = None
        if "principal-full.png" in info["url"] and os.path.exists("/tmp/principal-full.png"):
            local_src = "/tmp/principal-full.png"
        elif "chrman-full.png" in info["url"] and os.path.exists("/tmp/chrman-full.png"):
            local_src = "/tmp/chrman-full.png"
        elif "hod-desk.jpg" in info["url"] and os.path.exists("/tmp/hod-desk.jpg"):
            local_src = "/tmp/hod-desk.jpg"
            
        if local_src:
            standardize_image(local_src, out_path, crop=info.get("crop"))
            continue
            
        try:
            req = urllib.request.Request(info["url"], headers=headers)
            with urllib.request.urlopen(req, timeout=12, context=ctx) as r:
                with open(raw_path, "wb") as f:
                    f.write(r.read())
            standardize_image(raw_path, out_path, crop=info.get("crop"))
        except Exception as e:
            print(f"  ✗ Failed downloading {info['name']} ({info['url']}): {e}")

if __name__ == "__main__":
    main()
