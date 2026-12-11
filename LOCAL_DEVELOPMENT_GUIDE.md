# ACMESGA 2027 — Local Development Guide (macOS Without XAMPP)

XAMPP is no longer used or supported in this workspace. This project uses the native **PHP built-in development server** (`php -S`) with **SQLite 3** zero-configuration persistence (`database/acmesga.sqlite`), plus a **Python static preview mode** for inspecting HTML/CSS/JS builds when PHP is not yet installed.

---

## 1. Environment Check

Run the diagnostics script from the project root (`/Users/saptarshimajumder/Desktop/acmega_website`):

```zsh
./scripts/check-environment.sh
```

### Observed macOS Environment (`2026-12-11`)
- **macOS:** 27.2.1 (`arm64`)
- **Python 3:** 3.14.2 (`/Library/Frameworks/Python.framework/Versions/3.14/bin/python3`) — installed
- **SQLite 3:** 3.54.0 (`/usr/bin/sqlite3`) — installed
- **Git:** 2.54.0 (`/usr/bin/git`) — installed
- **PHP & Homebrew:** **Not yet installed** on this Mac (Homebrew `/opt/homebrew` requires macOS administrator approval/`sudo`).

---

## 2. Installing PHP on macOS (For Full-Stack PHP Execution)

To run all `.php` pages, `api/contact.php`, `admin/`, and SQLite persistence locally without XAMPP, install Homebrew and PHP in Terminal (requires your macOS administrator password):

```zsh
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
echo 'eval "$(/opt/homebrew/bin/brew shellenv)"' >> ~/.zprofile
eval "$(/opt/homebrew/bin/brew shellenv)"
brew install php
```

Confirm installation:

```zsh
./scripts/check-environment.sh
php -v
```

### Optional Dev `.env` Setup
For local admin console testing, copy `.env.example` to `.env` (never commit `.env` to Git):

```zsh
cp .env.example .env
```

---

## 3. Starting & Stopping the Local Server

### Full-Stack PHP Mode (Requires PHP)
Starts `php -S 127.0.0.1:8080 -t . router.php` supporting root `/` as well as `/ACMESGA/` and `/ACMESGA-2027/` subdirectory paths:

```zsh
./scripts/start-local.sh
```
- **Preview URLs:**
  - `http://localhost:8080/`
  - `http://localhost:8080/ACMESGA-2027/`
  - `http://localhost:8080/ACMESGA/`

### Static HTML/CSS/JS Preview Mode (Works Immediately with Python 3)
Previews `delivery/static/` over HTTP (`python3 -m http.server 8080 --bind 127.0.0.1`):

```zsh
./scripts/start-local.sh --static
```
- **Preview URL:** `http://localhost:8080/`
- **Limitation:** Static mode previews the synchronized HTML/CSS/JS interface (`index.html`, countdown, tracks filter, 12-combination fee calculator, poster modal, FAQ accordion), whereas server-side PHP form handlers (`api/contact.php`) and `admin/` require PHP mode.

### Stopping the Server
Safely stops only the project's local server PID recorded in `.server.pid`:

```zsh
./scripts/stop-local.sh
```

---

## 4. Rebuilding Assets, Static Build & Production Package

Whenever `config/conference.json` is modified:

```zsh
python3 scripts/generate_downloads.py
python3 scripts/build.py
python3 tests/run_qa_checks.py
```

---

## 5. Troubleshooting

- **Port 8080 already in use:** Run with an alternate port: `ACMESGA_PORT=8090 ./scripts/start-local.sh`
- **PHP command not found after installing Homebrew:** Ensure `eval "$(/opt/homebrew/bin/brew shellenv)"` is loaded in your current shell session.
- **SQLite permission error:** Verify `database/` and `uploads/` directories are writable by your user (`chmod -R u+rwX database uploads`).
