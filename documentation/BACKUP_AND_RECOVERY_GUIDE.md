# ACMESGA 2027 — Baseline Backup & Recovery Guide

## 1. Verified Baseline Backup Details
- **Backup File:** `/Users/saptarshimajumder/Desktop/acmega_website/backups/acmesga_baseline_20261211_120722.tar.gz`
- **Size:** `81,220,896` bytes (`~77.5 MB`)
- **Contents:** Complete verbatim clone of `https://github.com/Saptarshi2005/acmesga-website` at commit `836b6ca` (`345` verified archive entries, including full `.git` history).
- **Exclusion Policy:** `backups/` is listed in `.gitignore` and excluded from `delivery/production/ACMESGA_2027_Website_Final_Production.zip` so backup archives are never exposed publicly or committed to Git.

---

## 2. Verification of Backup Integrity

Verify the archive contents anytime without extracting:

```zsh
tar -tzvf /Users/saptarshimajumder/Desktop/acmega_website/backups/acmesga_baseline_20261211_120722.tar.gz | head -n 30
```

---

## 3. Full Baseline Restoration Procedure

To restore the recovered pre-redesign baseline into a clean folder:

```zsh
mkdir -p ~/Desktop/acmega_website_restored
tar -xzf /Users/saptarshimajumder/Desktop/acmega_website/backups/acmesga_baseline_20261211_120722.tar.gz -C ~/Desktop/acmega_website_restored
cd ~/Desktop/acmega_website_restored
git status
git log --oneline -n 5
```

---

## 4. Branch Recovery Inside Workspace

Current redesigned work lives on the dedicated branch `redesign-2027-final` without modifying `main` (`836b6ca`). To switch back to the recovered `main` snapshot cleanly:

```zsh
cd /Users/saptarshimajumder/Desktop/acmega_website
git checkout main
```
