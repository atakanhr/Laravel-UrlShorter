# URL Shortener

A small, self-hosted URL shortener built with Laravel 13, with a Filament admin panel.

![Home page](.github/home.png)

## Features

- Paste a long link, get a short one, copy it with one click
- The same URL always gets the same short link
- Admin panel to search, add, edit and delete links
- Click count and last click time for every link
- Works on phones, including the admin panel
- Rate limit of 30 new links a minute per visitor
- Works with SQLite, MySQL and MariaDB
- No frontend build step, so Node.js is not needed

## Quick start

You need PHP 8.3 or newer with the `intl` and `zip` extensions, and Composer 2.

```bash
git clone https://github.com/atakanhr/Laravel-UrlShorter.git
cd Laravel-UrlShorter
composer run setup
php artisan serve
```

Open <http://localhost:8000>.

`composer run setup` installs the dependencies, creates `.env`, generates the application key and creates an SQLite database. Run it once: running it again replaces the application key.

## Admin panel

![Admin panel](.github/admin.jpg)

There is no public sign-up. Create an admin from the command line, then sign in at <http://localhost:8000/admin>:

```bash
php artisan make:filament-user
```

Every user in the `users` table is an admin with full access.

## Configuration

Settings live in `.env`. These are the ones you are most likely to change:

| Setting | Default | Notes |
| --- | --- | --- |
| `APP_NAME` | `URL Shortener` | Shown in the browser tab and the admin panel |
| `APP_URL` | `http://localhost:8000` | The public address of the site |
| `APP_DEBUG` | `true` | Set to `false` on a public server |
| `DB_CONNECTION` | `sqlite` | For MySQL use `mysql`, and fill in the other `DB_*` values |

After switching databases, run `php artisan migrate`.

## Docker

`compose.yaml` runs the app with Nginx, PHP 8.4 and MariaDB:

```bash
cp .env.example .env
docker compose run --rm composer install
docker compose run --rm artisan key:generate
docker compose run --rm artisan migrate
docker compose run --rm artisan make:filament-user
docker compose up -d
```

Open <http://localhost>. The passwords in `compose.yaml` are for local use only.

## How it works

| Route | What it does |
| --- | --- |
| `GET /` | Shows the form |
| `POST /links` | Saves the URL and shows its short link |
| `GET /{code}` | Counts the click and redirects to the long URL |
| `/admin` | Admin panel |

The code is the row's id written in base 36, so it is short and never repeats. This also means codes can be guessed, so do not shorten links that must stay private.

URLs are matched by their SHA-256 hash. That keeps lookups fast and treats `/Abc` and `/abc` as different pages, which MySQL's own text comparison does not.

The main files:

```text
app/Models/Link.php                    creating links and counting clicks
app/Http/Controllers/LinkController.php
app/Filament/                          admin panel
resources/views/home.blade.php         home page
public/css/app.css, public/js/app.js   its styles and script
docker/, compose.yaml                  Docker setup
```

## Development

```bash
composer test   # run the tests
composer lint   # fix the code style
```

## Credits

The [Outfit](https://github.com/Outfitio/Outfit-Fonts) font is included under the SIL Open Font License 1.1.
