#!/usr/bin/env bash
# Moves the site from SQLite to its own MySQL database: sudo bash deploy/mysql.sh
# Run it once, after install.sh. It touches no other database.
set -euo pipefail
stop() { printf '\nSTOPPED: %s\n' "$1" >&2; exit 1; }
[ "$(id -u)" = 0 ] || stop "Run it with sudo."
cd "$(dirname "$0")/.."
PHP=/usr/bin/php8.3
DB=ehab_portfolio
DB_USER=ehab_portfolio

grep -q '^APP_KEY=base64:' .env 2>/dev/null || stop "Run deploy/install.sh first."
grep -q '^DB_CONNECTION=mysql' .env && stop "The site already uses MySQL. Nothing was changed."
command -v mysql >/dev/null || stop "MySQL is not on this server. Nothing was changed."

# On Ubuntu root usually needs no password. If it does here, ask once.
if ! mysql -u root -e 'select 1' >/dev/null 2>&1; then
    read -rsp "MySQL root password (it stays hidden): " MYSQL_PWD; echo
    export MYSQL_PWD
    mysql -u root -e 'select 1' >/dev/null || stop "MySQL did not accept the root login. Nothing was changed."
fi
TABLES=$(mysql -u root -Nse "select count(*) from information_schema.tables where table_schema='$DB'")
[ "$TABLES" = 0 ] || stop "The database $DB already has $TABLES tables. Nothing was changed."

if ! $PHP -m | grep -qx pdo_mysql; then
    DEBIAN_FRONTEND=noninteractive apt-get install -yq --no-upgrade --no-install-recommends php8.3-mysql
    systemctl reload php8.3-fpm
fi

# A random password, kept only in .env. It goes through stdin so it never shows in the process list.
PASS="Pf_$(od -An -tx1 -N24 /dev/urandom | tr -d ' \n')-Q"
mysql -u root <<SQL
CREATE DATABASE IF NOT EXISTS $DB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$PASS';
ALTER USER '$DB_USER'@'localhost' IDENTIFIED BY '$PASS';
GRANT ALL PRIVILEGES ON $DB.* TO '$DB_USER'@'localhost';
SQL

cp -p .env .env.backup
undo() {
    mysql -u root -e "DROP DATABASE IF EXISTS $DB" || true   # it was empty when this script started
    cat .env.backup > .env && rm -f .env.backup
    $PHP artisan optimize >/dev/null || true
    chown -R www-data:www-data storage bootstrap/cache
    stop "The move failed, so the site is back on SQLite. Send the lines above."
}
trap undo ERR

DB="$DB" DB_USER="$DB_USER" PASS="$PASS" $PHP -r '
$env = file_get_contents(".env");
$set = ["DB_CONNECTION" => "mysql", "DB_HOST" => "localhost", "DB_PORT" => "3306", "DB_DATABASE" => getenv("DB"),
    "DB_USERNAME" => getenv("DB_USER"), "DB_PASSWORD" => getenv("PASS")];
foreach ($set as $name => $value) {
    $env = preg_replace("/^#? ?$name=.*$/m", "$name=$value", $env, 1, $found);
    if (! $found) { $env .= "\n$name=$value"; }
}
file_put_contents(".env", $env);'

$PHP artisan config:clear
$PHP artisan migrate --force

# Projects, admin logins and messages come along from SQLite.
cat > storage/app/private/move.php <<'PHP'
<?php
use Illuminate\Support\Facades\DB;

config(['database.connections.old' => ['driver' => 'sqlite', 'database' => database_path('database.sqlite'), 'prefix' => '']]);
DB::transaction(function () {
    foreach (['users', 'projects', 'messages', 'daily_counts'] as $table) {
        $rows = DB::connection('old')->table($table)->get()->map(fn ($row) => (array) $row);
        $rows->chunk(100)->each(fn ($part) => DB::table($table)->insert($part->values()->all()));
        if (DB::table($table)->count() !== $rows->count()) {
            throw new RuntimeException("$table was not copied completely.");
        }
        echo "$table: {$rows->count()}\n";
    }
});
PHP
$PHP -r '
require "vendor/autoload.php";
(require "bootstrap/app.php")->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
require "storage/app/private/move.php";'
rm -f storage/app/private/move.php

$PHP artisan optimize
chown -R www-data:www-data storage bootstrap/cache
if command -v supervisorctl >/dev/null; then supervisorctl restart portfolio-worker || true; fi
trap - ERR
unset MYSQL_PWD
rm -f .env.backup
printf '\nThe site now uses the MySQL database %s. The old SQLite file is still in database/.\n' "$DB"
