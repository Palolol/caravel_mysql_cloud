#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

# 1. Install PHP dependencies
if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist
fi

# 2. Ensure .env exists (created from .env.example in a fresh Codespace)
if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
fi

# 3. Apply Codespaces Secrets / environment overrides into .env if provided
set_env_var() {
  local key="$1"
  local val="$2"
  [ -z "$val" ] && return 0
  if grep -qE "^#?[[:space:]]*${key}=" .env; then
    KEY="$key" VAL="$val" perl -i -pe 's/^#?\s*\Q$ENV{KEY}\E=.*/$ENV{KEY}=$ENV{VAL}/' .env
  else
    printf '\n%s=%s\n' "$key" "$val" >> .env
  fi
}

if [ -f .env ]; then
  set_env_var "DB_CONNECTION" "${DB_CONNECTION:-}"
  set_env_var "DB_HOST" "${DB_HOST:-}"
  set_env_var "DB_PORT" "${DB_PORT:-}"
  set_env_var "DB_DATABASE" "${DB_DATABASE:-}"
  set_env_var "DB_USERNAME" "${DB_USERNAME:-}"
  set_env_var "DB_PASSWORD" "${DB_PASSWORD:-}"
  set_env_var "CLOUD_DB_HOST" "${CLOUD_DB_HOST:-}"
  set_env_var "CLOUD_DB_PORT" "${CLOUD_DB_PORT:-}"

  # 4. Generate APP_KEY if empty
  if grep -qE '^APP_KEY=[[:space:]]*$' .env; then
    php artisan key:generate --force
  fi
fi

# 5. Install Node dependencies & build frontend assets if npm is available
if command -v npm >/dev/null 2>&1 && [ -f package.json ]; then
  if [ ! -d node_modules ]; then
    npm install --no-audit --no-fund
  fi
  if [ ! -f public/build/manifest.json ]; then
    npm run build
  fi
fi

# 6. Ensure writable storage and cache directories
mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache || true

# 7. Clear config cache and run migrations if DB is reachable
php artisan config:clear || true
if php artisan migrate --force; then
  echo "Database migrations are up to date."
else
  echo "Warning: Could not run migrations yet. Set DB_PASSWORD in .env (or Codespaces Secrets) and allow Codespaces IP in Sabay firewall."
fi
