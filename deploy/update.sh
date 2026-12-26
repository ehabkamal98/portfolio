#!/usr/bin/env bash
# Run on the server after each git pull: sudo bash deploy/update.sh
set -euo pipefail
cd "$(dirname "$0")/.."
export COMPOSER_ALLOW_SUPERUSER=1
PHP=$(command -v php8.3 || command -v php)
"$PHP" "$(command -v composer)" install --no-dev --optimize-autoloader --no-interaction
touch database/database.sqlite
"$PHP" artisan migrate --force
"$PHP" artisan optimize
chown -R www-data:www-data storage bootstrap/cache database
"$PHP" artisan queue:restart
echo "Updated."
