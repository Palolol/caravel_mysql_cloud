#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

if [ ! -f vendor/autoload.php ] || [ ! -f .env ]; then
  bash .devcontainer/setup.sh
fi

if [ -f .env ] && grep -qE '^APP_KEY=[[:space:]]*$' .env; then
  php artisan key:generate --force
fi

# Stop any background artisan serve started by devcontainer postStartCommand
pkill -f "php artisan serve" >/dev/null 2>&1 || true

php artisan config:clear

if ! php artisan migrate --force; then
  echo "Warning: Migrations failed or database is unreachable. Starting server anyway..."
fi

exec php artisan serve --host=0.0.0.0 --port=8000
