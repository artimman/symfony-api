#!/usr/bin/env bash
set -e

# Nowy katalog projektu (bez /app)
cd /var/www/html

# Install composer dependencies if vendor missing
if [ ! -d vendor ]; then
  echo "→ Installing Composer dependencies"
  composer install --no-interaction
fi

# Fix Symfony cache permissions
mkdir -p var/cache var/log
chmod -R 777 var

echo "→ Entrypoint finished. Starting PHP-FPM..."
exec "$@"
