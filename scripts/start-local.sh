#!/bin/zsh
# ACMESGA 2027 - Start Local Development Server (PHP built-in server, no XAMPP)
# Usage:
#   ./scripts/start-local.sh            # Starts PHP full-stack server on 127.0.0.1:8080
#   ./scripts/start-local.sh --static   # Starts static preview server (build/ or root HTML only)

set -u

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
PROJECT_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"
PID_FILE="${PROJECT_ROOT}/.server.pid"
LOG_FILE="${PROJECT_ROOT}/.server.log"
HOST="127.0.0.1"
PORT="${ACMESGA_PORT:-8080}"
MODE="php"

if [[ "${1:-}" == "--static" ]]; then
  MODE="static"
fi

if [[ -f "${PID_FILE}" ]]; then
  EXISTING_PID="$(cat "${PID_FILE}" 2>/dev/null || true)"
  if [[ -n "${EXISTING_PID}" ]] && kill -0 "${EXISTING_PID}" 2>/dev/null; then
    echo "Server already running (PID ${EXISTING_PID}) at http://localhost:${PORT}/"
    exit 0
  else
    rm -f "${PID_FILE}"
  fi
fi

# Check port availability
if lsof -iTCP:"${PORT}" -sTCP:LISTEN >/dev/null 2>&1; then
  echo "ERROR: Port ${PORT} is already in use. Set ACMESGA_PORT=<other_port> and retry."
  exit 1
fi

if [[ "${MODE}" == "php" ]]; then
  if ! command -v php >/dev/null 2>&1; then
    echo "ERROR: PHP binary is not installed on this Mac (XAMPP is intentionally unused)."
    echo "Run ./scripts/check-environment.sh for installation instructions, or preview the"
    echo "static HTML build only with: ./scripts/start-local.sh --static"
    exit 1
  fi

  if [[ ! -f "${PROJECT_ROOT}/index.php" || ! -f "${PROJECT_ROOT}/router.php" ]]; then
    echo "ERROR: Missing index.php or router.php in ${PROJECT_ROOT}"
    exit 1
  fi

  nohup php -S "${HOST}:${PORT}" -t "${PROJECT_ROOT}" "${PROJECT_ROOT}/router.php" >"${LOG_FILE}" 2>&1 &
  NEW_PID=$!
  echo "${NEW_PID}" > "${PID_FILE}"
  sleep 1
  if kill -0 "${NEW_PID}" 2>/dev/null; then
    echo "ACMESGA 2027 PHP Full-Stack Server started (PID ${NEW_PID})"
    echo "Local URL (root)        : http://localhost:${PORT}/"
    echo "Local URL (subdirectory): http://localhost:${PORT}/ACMESGA-2027/"
    echo "Stop with               : ./scripts/stop-local.sh"
  else
    echo "ERROR: PHP server failed to start. Check ${LOG_FILE}"
    rm -f "${PID_FILE}"
    exit 1
  fi
else
  STATIC_ROOT="${PROJECT_ROOT}/delivery/static"
  if [[ ! -f "${STATIC_ROOT}/index.html" ]]; then
    echo "ERROR: Static build not found at ${STATIC_ROOT}. Run python3 scripts/build.py first."
    exit 1
  fi
  nohup python3 -m http.server "${PORT}" --bind "${HOST}" --directory "${STATIC_ROOT}" >"${LOG_FILE}" 2>&1 &
  NEW_PID=$!
  echo "${NEW_PID}" > "${PID_FILE}"
  sleep 1
  if kill -0 "${NEW_PID}" 2>/dev/null; then
    echo "ACMESGA 2027 Static Preview Server started (PID ${NEW_PID}, static HTML/CSS/JS only)"
    echo "Document Root           : ${STATIC_ROOT}"
    echo "Local URL               : http://localhost:${PORT}/"
    echo "Note                    : PHP forms & admin endpoints require PHP mode (without --static)."
    echo "Stop with               : ./scripts/stop-local.sh"
  else
    echo "ERROR: Static preview server failed to start. Check ${LOG_FILE}"
    rm -f "${PID_FILE}"
    exit 1
  fi
fi
