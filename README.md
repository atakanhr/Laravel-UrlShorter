# URL Shortener

A simple URL shortener built with Laravel 13. Paste a link, get a short one; opening the short link redirects to the original.

![Screenshot](.github/ss-1.png)

## Requirements

- PHP 8.3 or newer
- Composer 2

There is no frontend build step, so Node.js is not needed.

## Installation

```bash
git clone https://github.com/atakanhr/Laravel-UrlShorter.git
cd Laravel-UrlShorter
composer run setup
php artisan serve
```

`composer run setup` installs the dependencies, creates `.env`, generates the application key and creates the database tables. The app is then at <http://localhost:8000>.

SQLite is the default database. To use MySQL, set `DB_CONNECTION=mysql` and the other `DB_*` values in `.env`, then run `php artisan migrate`.

## Tests

```bash
composer test
```

## Docker

The `auto-deployment` folder runs the app with Nginx, PHP and MariaDB. From inside that folder:

```bash
cp ../.env.example ../.env
docker compose run --rm composer install
docker compose run --rm artisan key:generate
docker compose run --rm artisan migrate
docker compose up -d
```

The app is then at <http://localhost>.
