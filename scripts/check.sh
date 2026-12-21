#!/usr/bin/env bash
# Intended for an isolated checkout. Tests always require in-memory SQLite.
set -euo pipefail
cd "$(dirname "$0")/.."
composer validate --strict
composer install --no-interaction --prefer-dist
composer audit --locked
npm ci
npm audit
npm run build
# Never overwrite a developer's environment file or application key.
if [[ ! -f .env ]]; then
  cp .env.example .env
  php artisan key:generate --ansi
fi
php artisan test
