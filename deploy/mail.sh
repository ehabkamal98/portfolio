#!/usr/bin/env bash
# Sets the email service and sends a test. Run it on the server: sudo bash deploy/mail.sh
# DigitalOcean blocks ports 25, 465 and 587, so Gmail cannot be used directly.
# Brevo's free plan works through port 2525.
set -euo pipefail
[ "$(id -u)" = 0 ] || { echo "Run it with sudo."; exit 1; }
cd "$(dirname "$0")/.."

read -rp  "Brevo SMTP login: " LOGIN
read -rsp "Brevo SMTP key (it stays hidden): " KEY; echo
read -rp  "Send from (an address verified in Brevo): " FROM

LOGIN="$LOGIN" KEY="$KEY" FROM="$FROM" php8.3 -r '
$file = ".env"; $env = file_get_contents($file);
$set = ["MAIL_MAILER" => "smtp", "MAIL_SCHEME" => "smtp", "MAIL_HOST" => "smtp-relay.brevo.com", "MAIL_PORT" => "2525",
    "MAIL_USERNAME" => getenv("LOGIN"), "MAIL_PASSWORD" => getenv("KEY"), "MAIL_FROM_ADDRESS" => getenv("FROM")];
foreach ($set as $name => $value) {
    $value = trim($value);
    if ($value === "" || preg_match("/[\"\\\\\$\s]/", $value)) { fwrite(STDERR, "$name is empty or has a character that cannot be used.\n"); exit(1); }
    $env = preg_replace_callback("/^$name=.*$/m", fn () => "$name=\"$value\"", $env, 1, $found);
    if (! $found) { $env .= "\n$name=\"$value\""; }
}
file_put_contents($file, $env);'

php8.3 artisan optimize >/dev/null
php8.3 artisan queue:restart
php8.3 artisan tinker --execute 'Illuminate\Support\Facades\Mail::raw("The contact form email works.", fn ($m) => $m->to(config("portfolio.email"))->subject("Portfolio email test"));'
chown -R www-data:www-data storage bootstrap/cache
echo "Sent to your inbox. If it is not there in two minutes, look in Spam."
