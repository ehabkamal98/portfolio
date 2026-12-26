#!/usr/bin/env bash
# Run on the server after each git pull: sudo bash deploy/update.sh
set -euo pipefail
cd "$(dirname "$0")/.."
export COMPOSER_ALLOW_SUPERUSER=1
PHP=$(command -v php8.3 || command -v php)
# A Composer of its own: the one packaged by Ubuntu is old and fails on PHP 8.3 without intl.
COMPOSER_BIN=/usr/local/lib/portfolio/composer
if [ ! -s "$COMPOSER_BIN" ]; then
    mkdir -p "$(dirname "$COMPOSER_BIN")"
    curl -fsSL https://getcomposer.org/download/latest-stable/composer.phar -o "$COMPOSER_BIN.new"
    mv "$COMPOSER_BIN.new" "$COMPOSER_BIN"
fi
"$PHP" "$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction
touch database/database.sqlite
"$PHP" artisan migrate --force
"$PHP" artisan optimize
chown -R www-data:www-data storage bootstrap/cache database
"$PHP" artisan queue:restart
echo "Updated."
