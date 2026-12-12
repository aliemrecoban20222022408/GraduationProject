#!/bin/bash
set -euo pipefail

APP_DIR="${APP_DIR:-/opt/graduationproject}"

if [ "$(id -u)" -eq 0 ]; then
  SUDO=()
else
  SUDO=(sudo)
fi

export DEBIAN_FRONTEND=noninteractive

if ! command -v docker >/dev/null 2>&1; then
  "${SUDO[@]}" apt-get update
  "${SUDO[@]}" apt-get install -y ca-certificates curl
  curl -fsSL https://get.docker.com | "${SUDO[@]}" sh
fi

if ! "${SUDO[@]}" docker compose version >/dev/null 2>&1; then
  "${SUDO[@]}" apt-get update
  "${SUDO[@]}" apt-get install -y docker-compose-plugin
fi

"${SUDO[@]}" systemctl enable --now docker
"${SUDO[@]}" usermod -aG docker "$(whoami)" || true

"${SUDO[@]}" mkdir -p "$APP_DIR"
"${SUDO[@]}" chown -R "$(whoami)":"$(whoami)" "$APP_DIR"

if command -v ufw >/dev/null 2>&1 && "${SUDO[@]}" ufw status | grep -q "Status: active"; then
  "${SUDO[@]}" ufw allow 22667/tcp || true
  "${SUDO[@]}" ufw allow OpenSSH || true
  "${SUDO[@]}" ufw allow 80/tcp || true
  "${SUDO[@]}" ufw allow 8080/tcp || true
fi

if ! command -v curl >/dev/null 2>&1; then
  "${SUDO[@]}" apt-get update
  "${SUDO[@]}" apt-get install -y curl
fi

if ! command -v openssl >/dev/null 2>&1; then
  "${SUDO[@]}" apt-get update
  "${SUDO[@]}" apt-get install -y openssl
fi

echo "Server is ready for deployment in ${APP_DIR}."
