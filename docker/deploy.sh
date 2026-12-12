#!/bin/bash
set -euo pipefail

APP_DIR="${APP_DIR:-/opt/graduationproject}"
cd "$APP_DIR"

if docker info >/dev/null 2>&1; then
  DOCKER=(docker)
elif sudo docker info >/dev/null 2>&1; then
  DOCKER=(sudo docker)
else
  echo "Docker is not available for this user." >&2
  exit 1
fi

if [ -z "${IMAGE_NAME:-}" ]; then
  echo "IMAGE_NAME is required." >&2
  exit 1
fi

IMAGE_TAG="${IMAGE_TAG:-latest}"

if [ ! -f .env ]; then
  APP_KEY_VALUE="${APP_KEY:-}"
  if [ -z "$APP_KEY_VALUE" ]; then
    APP_KEY_VALUE="base64:$(openssl rand -base64 32)"
  fi

  umask 077
  cat > .env <<EOF
APP_NAME=GraduationProject
APP_URL=${APP_URL:-http://178.210.178.37}
APP_KEY=${APP_KEY_VALUE}
MYSQL_DATABASE=graduationproject
MYSQL_USER=laravel
MYSQL_PASSWORD=$(openssl rand -hex 16)
MYSQL_ROOT_PASSWORD=$(openssl rand -hex 16)
IMAGE_NAME=${IMAGE_NAME}
IMAGE_TAG=${IMAGE_TAG}
EOF
  chmod 600 .env
fi

if grep -q '^IMAGE_NAME=' .env; then
  sed -i "s|^IMAGE_NAME=.*|IMAGE_NAME=${IMAGE_NAME}|" .env
else
  printf '\nIMAGE_NAME=%s\n' "$IMAGE_NAME" >> .env
fi

if grep -q '^IMAGE_TAG=' .env; then
  sed -i "s|^IMAGE_TAG=.*|IMAGE_TAG=${IMAGE_TAG}|" .env
else
  printf 'IMAGE_TAG=%s\n' "$IMAGE_TAG" >> .env
fi

if [ -n "${GHCR_TOKEN:-}" ]; then
  printf '%s' "$GHCR_TOKEN" | "${DOCKER[@]}" login ghcr.io -u "${GHCR_USER:-github}" --password-stdin
fi

"${DOCKER[@]}" compose --env-file .env -f docker-compose.prod.yml pull
"${DOCKER[@]}" compose --env-file .env -f docker-compose.prod.yml up -d --remove-orphans

if [ -n "${GHCR_TOKEN:-}" ]; then
  "${DOCKER[@]}" logout ghcr.io >/dev/null 2>&1 || true
fi

attempt=0
until curl -fsS http://127.0.0.1/up >/dev/null || curl -fsS http://127.0.0.1:8080/up >/dev/null; do
  attempt=$((attempt + 1))
  if [ "$attempt" -ge 40 ]; then
    echo "Application did not become healthy in time." >&2
    "${DOCKER[@]}" compose --env-file .env -f docker-compose.prod.yml ps || true
    "${DOCKER[@]}" compose --env-file .env -f docker-compose.prod.yml logs --tail=150 || true
    exit 1
  fi
  sleep 3
done

curl -fsS http://127.0.0.1/up || curl -fsS http://127.0.0.1:8080/up
echo
"${DOCKER[@]}" compose --env-file .env -f docker-compose.prod.yml ps
"${DOCKER[@]}" image prune -f >/dev/null || true
