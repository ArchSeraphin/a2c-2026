#!/usr/bin/env bash
# Script lancé par Plesk après chaque pull Git.
# Configurer dans : Plesk > Domain > Git > Repository > Actions > Additional deploy actions

set -euo pipefail

cd "$(dirname "$0")/.."

echo "→ composer install"
composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

echo "→ php artisan migrate"
php artisan migrate --force

echo "→ npm ci && npm run build"
npm ci --silent
npm run build

echo "→ php artisan optimize"
php artisan optimize

echo "→ php artisan storage:link (idempotent)"
php artisan storage:link || true

echo "→ Permissions storage & bootstrap/cache"
chmod -R ug+rwX storage bootstrap/cache

echo "✓ Deploy done."
