#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

# Ensure .env and APP_KEY exist locally (no downloads)
if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
fi

if [ -f .env ] && grep -qE '^APP_KEY=[[:space:]]*\r?$' .env; then
  php artisan key:generate --force
fi

# Ensure/restart phpMyAdmin without pulling/downloading
if command -v docker >/dev/null 2>&1 && docker info >/dev/null 2>&1; then
  echo "Restarting phpMyAdmin container (no build/download)..."
  docker compose -f .devcontainer/docker-compose.yml --env-file .env up -d --no-build --force-recreate phpmyadmin
elif curl -fsS --max-time 2 -o /dev/null http://phpmyadmin:80 2>/dev/null; then
  echo "phpMyAdmin is running (http://phpmyadmin:80 / forwarded phpMyAdmin port)."
else
  echo "Note: phpMyAdmin container is managed by Codespaces (.devcontainer/docker-compose.yml)."
fi

# Stop any running Laravel server holding port 8000
pkill -f "php artisan serve" >/dev/null 2>&1 || true
pkill -f "0.0.0.0:8000" >/dev/null 2>&1 || true
sleep 0.5

php artisan config:clear

echo "Starting Laravel on http://0.0.0.0:8000 (forwarded port 8000)..."
exec php artisan serve --host=0.0.0.0 --port=8000
