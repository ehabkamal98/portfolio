#!/usr/bin/env bash
# First install on an Ubuntu server. Safe to run again.
#   sudo bash deploy/install.sh ehab-kamal.com
# It adds one nginx site and touches no other site on the server.
set -euo pipefail

DOMAIN="${1:-}"
APP=/var/www/portfolio
say()  { printf '\n\033[1;36m== %s\033[0m\n' "$1"; }
stop() { printf '\n\033[1;31mSTOPPED: %s\033[0m\n' "$1" >&2; exit 1; }

[ "$(id -u)" = 0 ] || stop "Run it with sudo."
[[ "$DOMAIN" =~ ^[a-z0-9-]+(\.[a-z0-9-]+)+$ ]] || stop "Give the domain: sudo bash deploy/install.sh ehab-kamal.com"
[ "$(cd "$(dirname "$0")/.." && pwd -P)" = "$APP" ] || stop "Put the project in $APP first."
. /etc/os-release
[ "$ID" = ubuntu ] || stop "This script is for Ubuntu. This server is $PRETTY_NAME."

# Another web server on port 80 may be serving other sites, so leave it alone.
if command -v ss >/dev/null && ss -ltnp 'sport = :80' | grep -q LISTEN && ! ss -ltnp 'sport = :80' | grep -q nginx; then
    ss -ltnp 'sport = :80'
    stop "Another program is using port 80. Nothing was changed. Send me the line above."
fi

# The other sites must be healthy before anything changes.
if command -v nginx >/dev/null; then
    nginx -t 2>/dev/null || stop "nginx already has a problem in another site. Run: nginx -t"
    if grep -rlsE "server_name[^;]*[[:space:]](www\\.)?${DOMAIN//./\\.}[[:space:];]" /etc/nginx/sites-enabled /etc/nginx/conf.d | grep -v portfolio; then
        stop "The file above already serves $DOMAIN."
    fi
fi

say "Installing packages"
export DEBIAN_FRONTEND=noninteractive
# Other sites may rely on the version behind the plain "php" command, so it is put back afterwards.
OLD_PHP=$(readlink -f /usr/bin/php 2>/dev/null || true)
apt-get update -q
if ! apt-cache show php8.3-fpm >/dev/null 2>&1; then
    apt-get install -yq software-properties-common
    add-apt-repository -y ppa:ondrej/php
    apt-get update -q
fi
# Only what is missing. Installed packages are left at the version they have.
WANT="php8.3-fpm php8.3-cli php8.3-sqlite3 php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip unzip curl supervisor"
command -v nginx >/dev/null || WANT="$WANT nginx"
command -v certbot >/dev/null || WANT="$WANT certbot python3-certbot-nginx"
apt-get install -yq --no-upgrade --no-install-recommends $WANT
if [ -n "$OLD_PHP" ] && [ -x "$OLD_PHP" ] && [ "$(readlink -f /usr/bin/php)" != "$OLD_PHP" ]; then
    update-alternatives --set php "$OLD_PHP"
    echo "The php command stays at $OLD_PHP."
fi
if ! command -v composer >/dev/null; then
    curl -fsSL https://getcomposer.org/download/latest-stable/composer.phar -o /usr/local/bin/composer
    chmod +x /usr/local/bin/composer
fi

say "Setting up the site"
cd "$APP"
PHP=/usr/bin/php8.3
if [ ! -f .env ]; then
    cp .env.example .env
    set_env() { sed -i "s|^#\? \?$1=.*|$1=$2|" .env; grep -q "^$1=" .env || echo "$1=$2" >> .env; }
    set_env APP_ENV production
    set_env APP_DEBUG false
    set_env APP_URL "https://$DOMAIN"
    set_env LOG_LEVEL warning
    set_env SESSION_SECURE_COOKIE true
fi
chown root:www-data .env && chmod 640 .env
bash deploy/update.sh
if ! grep -q '^APP_KEY=base64:' .env; then
    $PHP artisan key:generate --force
    $PHP artisan optimize
fi
if [ "$($PHP artisan tinker --execute 'echo App\Models\Project::count();' | tr -dc 0-9)" = 0 ]; then
    $PHP artisan db:seed --force
fi
chown -R www-data:www-data storage bootstrap/cache database

say "Setting up nginx and the email worker"
SITE=/etc/nginx/sites-available/portfolio
if [ ! -f "$SITE" ]; then
    sed "s/example\.com/$DOMAIN/g" deploy/nginx.conf > "$SITE"
fi
ln -sfn "$SITE" /etc/nginx/sites-enabled/portfolio
if ! nginx -t; then
    rm -f /etc/nginx/sites-enabled/portfolio
    stop "nginx does not accept the new site, so it was taken out again. The other sites were not touched."
fi
systemctl reload nginx
cp deploy/portfolio-worker.conf /etc/supervisor/conf.d/portfolio-worker.conf
supervisorctl reread
supervisorctl update portfolio-worker
if command -v ufw >/dev/null && ufw status | grep -q 'Status: active'; then
    ufw allow 'Nginx Full'
fi

say "Checking"
CODE=$(curl -s -o /dev/null -w '%{http_code}' -H "Host: $DOMAIN" http://127.0.0.1/ || true)
[ "$CODE" = 200 ] || [ "$CODE" = 301 ] || stop "The site answered $CODE. Send me: tail -n 40 $APP/storage/logs/laravel.log"

cat <<TXT

The site is running on this server. Next:
  1. Point the domain here, then:  certbot --nginx -d $DOMAIN -d www.$DOMAIN
  2. Make your admin login:        cd $APP && php8.3 artisan admin:create
  3. Turn on the email:            bash $APP/deploy/mail.sh
TXT
