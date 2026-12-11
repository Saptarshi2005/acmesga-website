#!/bin/zsh
# ACMESGA 2027 - Local Environment Diagnostics (No XAMPP)

set -u

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
PROJECT_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"
PORT="${ACMESGA_PORT:-8080}"

echo "============================================================"
echo "ACMESGA 2027 - macOS Environment Check"
echo "============================================================"
echo "Project Root : ${PROJECT_ROOT}"
echo "macOS Version: $(sw_vers -productVersion 2>/dev/null || uname -r)"
echo "Architecture : $(uname -m)"
echo ""

# Check PHP
if command -v php >/dev/null 2>&1; then
  echo "[OK] PHP       : $(php -v | head -n 1)"
  php -m | grep -qi "pdo_sqlite" && echo "     - pdo_sqlite: enabled" || echo "     - [WARN] pdo_sqlite: missing"
  php -m | grep -qi "pdo_mysql"  && echo "     - pdo_mysql : enabled" || echo "     - [INFO] pdo_mysql : not enabled (SQLite fallback available)"
else
  echo "[MISSING] PHP  : Not installed on this Mac."
  echo "                 To enable the full-stack PHP + SQLite server without XAMPP:"
  echo "                 1) Install Homebrew (requires macOS admin password):"
  echo "                    /bin/bash -c \"\$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)\""
  echo "                 2) Install PHP:"
  echo "                    brew install php"
fi

# Check Homebrew
if command -v brew >/dev/null 2>&1; then
  echo "[OK] Homebrew  : $(brew --version | head -n 1)"
else
  echo "[MISSING] Brew : Not installed"
fi

# Check Python 3
if command -v python3 >/dev/null 2>&1; then
  echo "[OK] Python 3  : $(python3 --version)"
else
  echo "[MISSING] Py3  : Not found"
fi

# Check Node/npm
if command -v node >/dev/null 2>&1; then
  echo "[OK] Node.js   : $(node --version)"
else
  echo "[INFO] Node.js : Not installed (not required for PHP/static runtime)"
fi

# Check SQLite3 & Git
command -v sqlite3 >/dev/null 2>&1 && echo "[OK] SQLite3   : $(sqlite3 --version)" || echo "[WARN] SQLite3 : Not found"
command -v git >/dev/null 2>&1     && echo "[OK] Git       : $(git --version)"     || echo "[WARN] Git     : Not found"

# Check port availability
if lsof -iTCP:"${PORT}" -sTCP:LISTEN >/dev/null 2>&1; then
  echo "[BUSY] Port ${PORT}: Currently in use"
else
  echo "[OK] Port ${PORT}  : Available"
fi

echo "============================================================"
