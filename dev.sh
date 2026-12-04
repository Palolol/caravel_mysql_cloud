#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

PHP_CLI=(php -d xdebug.mode=off)

# Ensure .env and APP_KEY exist locally (no downloads)
if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
fi

if [ -f .env ] && grep -qE '^APP_KEY=[[:space:]]*\r?$' .env; then
  "${PHP_CLI[@]}" artisan key:generate --force
fi

# Stop any running Laravel server (8000) or phpMyAdmin forwarder (8081)
pkill -f "artisan serve" >/dev/null 2>&1 || true
pkill -f "0.0.0.0:8000" >/dev/null 2>&1 || true
pkill -f "pma-proxy.php" >/dev/null 2>&1 || true
sleep 0.5

PMA_PID=""
cleanup() {
  if [ -n "$PMA_PID" ]; then
    kill "$PMA_PID" >/dev/null 2>&1 || true
  fi
}
trap cleanup INT TERM EXIT

# Forward port 8081 inside the Codespace container to phpMyAdmin so Codespaces auto-forwards 8081
if curl -fsS --max-time 2 -o /dev/null http://phpmyadmin:80 2>/dev/null; then
  "${PHP_CLI[@]}" .devcontainer/pma-proxy.php tcp://phpmyadmin:80 &
  PMA_PID=$!
  echo "Forwarding phpMyAdmin on http://0.0.0.0:8081 -> http://phpmyadmin:80"
elif curl -fsS --max-time 2 -o /dev/null http://127.0.0.1:80 2>/dev/null; then
  "${PHP_CLI[@]}" .devcontainer/pma-proxy.php tcp://127.0.0.1:80 &
  PMA_PID=$!
  echo "Forwarding phpMyAdmin on http://0.0.0.0:8081 -> http://127.0.0.1:80"
else
  echo "Warning: phpMyAdmin not reachable on phpmyadmin:80 or 127.0.0.1:80."
fi

rm -f public/hot
"${PHP_CLI[@]}" artisan config:clear

echo "Starting Laravel on http://0.0.0.0:8000 (forwarded port 8000)..."
"${PHP_CLI[@]}" artisan serve --host=0.0.0.0 --port=8000
