# Portfolio

My portfolio site, built with Laravel 13. The home page is a small 3D city on a computer chip, and each building is a project from the database.

![The city model](public/img/share.png)

## What it does

- **City model:** three.js, drawn from the `projects` table. The city grows by a row when it runs out of plots.
- **Contact form:** saves the message first, then emails it through the queue. Replying to that email answers the visitor.
- **WhatsApp link:** uses a username from `.env`, so no phone number is on the page.
- **Admin panel** at `/admin`: message inbox, projects, and a 30-day count of views, messages and WhatsApp taps.
- **Spam filter:** a time check, links, spam words, repeated text, other scripts and addresses that do not exist. What it catches waits in a Spam list and sends no email. The word list is in `config/portfolio.php`.
- **Protection:** CSRF, a hidden field for bots, rate limits on the form and on sign-in, a content security policy, and escaped output everywhere.
- **Privacy:** counts are per day. No visitor data or cookies are kept for them.

## Run it on your computer

You need PHP 8.3 with SQLite, and Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan admin:create
php artisan serve
```

In a second terminal, `php artisan queue:work` sends the emails. With `MAIL_MAILER=log` they are written to `storage/logs/laravel.log`.

## Checks

```bash
php artisan test
composer lint
composer stan
```

## Put it on a VPS

For Ubuntu 22.04 or 24.04. Put the project in `/var/www/portfolio`, then:

```bash
sudo bash /var/www/portfolio/deploy/install.sh your-domain.com
```

It installs the packages, prepares the database, adds one nginx site and starts the email worker. It stops without changing anything if another web server is using port 80. When the domain's A records point at the server:

```bash
certbot --nginx -d your-domain.com -d www.your-domain.com
cd /var/www/portfolio && php8.3 artisan admin:create
sudo bash /var/www/portfolio/deploy/mail.sh
```

`mail.sh` sets up [Brevo](https://www.brevo.com) on port 2525, because DigitalOcean blocks the usual mail ports, and sends a test.

For later updates, copy the new files over and run `sudo bash deploy/update.sh`.

Back up `database/database.sqlite`. It holds the messages and the projects.

## Add a project

Use **Projects** in the admin panel and choose one of the 16 building shapes. To draw a new shape, add a function to `D` in `public/js/city.js` and its name to `config/portfolio.php`.

## Credits

[three.js](https://threejs.org) (MIT) and [Instrument Sans](https://github.com/Instrument/instrument-sans) and [JetBrains Mono](https://github.com/JetBrains/JetBrainsMono) (SIL Open Font License).
