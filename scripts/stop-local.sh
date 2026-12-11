#!/bin/zsh
# ACMESGA 2027 - Stop Local Development Server safely

set -u

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
PROJECT_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"
PID_FILE="${PROJECT_ROOT}/.server.pid"

if [[ ! -f "${PID_FILE}" ]]; then
  echo "No running ACMESGA local server PID file found."
  exit 0
fi

TARGET_PID="$(cat "${PID_FILE}" 2>/dev/null || true)"
if [[ -n "${TARGET_PID}" ]] && kill -0 "${TARGET_PID}" 2>/dev/null; then
  CMD_NAME="$(ps -p "${TARGET_PID}" -o command= 2>/dev/null || true)"
  if [[ "${CMD_NAME}" == *"${PROJECT_ROOT}"* || "${CMD_NAME}" == *"http.server"* || "${CMD_NAME}" == *"php -S"* ]]; then
    kill "${TARGET_PID}"
    sleep 0.5
    echo "Stopped ACMESGA local server (PID ${TARGET_PID})."
  else
    echo "Refusing to stop PID ${TARGET_PID} (does not match ACMESGA local server)."
  fi
else
  echo "Server process is not running; cleaning stale PID file."
fi

rm -f "${PID_FILE}"
