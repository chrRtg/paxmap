# PaxmaP

**An interactive map and community gallery for the MMO Pax Dei.** Find resources, secrets and points of interest, share exact locations with friends and add your own screenshots.

[![License: MIT](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)
![PHP](https://img.shields.io/badge/PHP-8.5-777bb4)
![Laravel](https://img.shields.io/badge/Laravel-13-ff2d20)
![Filament](https://img.shields.io/badge/Filament-5-f59e0b)

Live: <https://map.paxtools.info> · Help: <https://map.paxtools.info/en/help>

![PaxmaP map](docs/img/paxmap-map.png)

This repository is the **backend**: the REST API, the Discord login and the admin panel. The map you see in the browser is the **frontend**, a separate repository:
**[paxmap-frontend](https://github.com/chrRtg/paxmap-frontend)**. This README covers both. Project notes for contributors and coding agents are in [CLAUDE.md](CLAUDE.md).

| | Repository | Stack | Runs on |
|---|---|---|---|
| Backend | this repo (`paxmap`) | Laravel 13, Filament 5, Livewire 4, MySQL | `api.paxtools.info` |
| Frontend | [`paxmap-frontend`](https://github.com/chrRtg/paxmap-frontend) | Vue 3, Vite, Pinia, Tailwind 4, Leaflet | `map.paxtools.info` |

## Features

For Pax Dei players:

- Maps of all regions (Merrie, Kerys, Inis Gallia, Lyonesse, Ancien) with zoom, full screen and a map switcher.
- Filters by category (resources, minables, plants, animals, secrets, points of interest, roleplay), with a history and saved **presets** such as "Gathering" or "Exploration".
- **Share exact locations:** every location has a number and a direct link, so "two bridges north of the Petra Dei" becomes a link a friend can open.
- Sign in with Discord to add, edit and delete your own locations and to use the "me" and "clan" filters.
- **Community gallery:** up to 4 images per location, uploaded from a file, by drag and drop or pasted from the clipboard, with crop and voting.
- Available in English, German, French, Spanish and Polish.

For the operator: an admin panel (Filament) for locations, categories, servers, gallery images, users and roles.

![PaxmaP gallery](docs/img/paxmap-gallery.png)

## Requirements

| | Version |
|---|---|
| PHP | 8.5 (at least 8.4.1 for Symfony 8; `composer.json` requires `^8.5`) with the extensions Laravel, Filament and the image library need (`php artisan about` and `composer install` report missing ones) |
| Composer | 2.x |
| MySQL | 8.4 |
| Node.js | 22.22.2+, 24.15+ or 26+ (for the assets of the admin panel and for the frontend) |
| Docker | optional, but the recommended way: `docker compose` starts PHP, nginx and MySQL |

You also need a Discord application for the login (see [Configuration](#configuration)) and the map tiles (see below).

## Local setup

The steps use the docker stack of this repository. Without Docker, run the same commands on your own PHP and MySQL.

```bash
git clone git@github.com:chrRtg/paxmap.git
git clone git@github.com:chrRtg/paxmap-frontend.git   # next to this repository

cd paxmap
cp .env.example .env
docker compose up -d --build

# Composer as your own user, so no root-owned files appear
docker compose exec --user 1000:33 -e HOME=/tmp -e COMPOSER_HOME=/tmp/composer php composer install

docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate
docker compose exec php php artisan storage:link

npm install && npm run build      # assets of the admin panel (public/build)
```

Then:

1. Edit `.env` (see [Configuration](#configuration)), at least the three `DISCORD_*` values.
2. **Map tiles:** download the tiles and unpack them into `public/map_tiles/` (see `public/map_tiles/MAPTILES_INSTALL.txt`). Without them the map stays empty.
3. Create a backend user (for example with `php artisan make:filament-user`) and give it the role `super_admin`, so it may open the panel.
4. The admin panel is at <http://localhost:8008/admin>.
5. Start the frontend, see [paxmap-frontend](https://github.com/chrRtg/paxmap-frontend#readme):

   ```bash
   cd ../paxmap-frontend
   npm install
   npm run dev          # http://localhost:5002
   ```

> Permissions: do **not** run `shield:generate` or `shield:setup`. The permission names (`create_pdlocation`, …) are fixed in `AppServiceProvider` and used by the API.

## Configuration

All settings live in `.env`. The file `.env.example` marks every line you have to touch with `INSTALL:`. The important ones:

| Variable | Meaning |
|---|---|
| `APP_URL` | Public URL of the API, e.g. `http://localhost:8008` |
| `APP_KEY` | Generate with `php artisan key:generate`. Never change it on a live server. |
| `APP_ENV`, `APP_DEBUG` | Live: `production` and `false` |
| `DB_*` | Database host, name, user and password |
| `FRONTEND_URL` | URL of the map without a trailing slash (also the allowed CORS origin) |
| `SANCTUM_STATEFUL_DOMAINS` | Host of the map, e.g. `localhost:5002` |
| `SESSION_DOMAIN` | Local `null`. Live the shared parent domain, e.g. `.example.org` |
| `SESSION_SECURE_COOKIE` | Live `true` (HTTPS only) |
| `SESSION_COOKIE` | Own cookie name, e.g. `paxmap_session` |
| `DISCORD_CLIENT_ID`, `DISCORD_CLIENT_SECRET` | From your Discord application, see [Discord application](#discord-application) |
| `DISCORD_REDIRECT_URI` | `<APP_URL>/api/auth/discord/callback`, registered in the Discord application |

Never commit `.env` or real secrets.

### Discord application

The map signs users in with Discord (OAuth2). You need your own Discord application:

1. Open the [Discord Developer Portal](https://discord.com/developers/applications) and click **New Application**.
2. **`DISCORD_CLIENT_ID`:** on the page **OAuth2** the field **Client ID** (also shown as *Application ID* on *General Information*). It is public.
3. **`DISCORD_CLIENT_SECRET`:** on the same page **Client Secret** → *Reset Secret*. Discord shows it only once. Keep it out of git.
4. **`DISCORD_REDIRECT_URI`:** under **OAuth2 → Redirects** add exactly `<APP_URL>/api/auth/discord/callback` (locally `http://localhost:8008/api/auth/discord/callback`) and use the same value in `.env`. Discord rejects the login if the two differ by even a character.

The login asks for the scopes `identify` and `guilds`. Background: [Discord documentation on OAuth2](https://discord.com/developers/docs/topics/oauth2) and on [applications](https://discord.com/developers/docs/resources/application). Use a separate application for local development and for production.

### Logins

- **Map:** Discord only. A session cookie (Laravel Sanctum, SPA mode) is used, there are no API tokens and no registration by password.
- **Backend:** name and password. Access to the panel needs the role `super_admin` or `panel_user`.

Both logins are independent and can exist side by side in the same browser.

## API

Base URL: `https://api.paxtools.info/api/` (local: `http://localhost:8008/api/`). Responses are JSON.

| Method | Path | Access |
|---|---|---|
| GET | `pdlocations` | public |
| GET | `pdservers`, `categories` | public |
| GET | `pdgallery/{id?}`, `pdgallery_categories` | public |
| POST | `pdlocations` | signed in |
| PUT / DELETE | `pdlocations/{id}` | signed in, own location (foreign ones need `delete_any_pdlocation`) |
| POST | `pdgallery` (image upload) | signed in |
| POST | `pdgalleryvote/vote/{id}/{vote}` | signed in, `create_pdgalleryvoting` |
| GET | `profile`, POST `logout` | signed in |
| GET | `auth/discord`, `auth/discord/callback` | Discord login (web route) |

Rate limits per minute: 120 for the whole API, 30 for write requests, 10 for the Discord login (per IP).

```bash
curl -s https://api.paxtools.info/api/pdservers
curl -s "https://api.paxtools.info/api/pdgallery" | head -c 500
```

Write requests need the session cookie and a CSRF token (`/sanctum/csrf-cookie`, header `X-XSRF-TOKEN`). The frontend does this in its `apiFetch` helper; look there for a working example. The list of routes is in [routes/api.php](routes/api.php).

## Tests

The tests use their own database `laravel_test`. Create it once:

```bash
docker compose exec -T db mysql -uroot -proot < .docker/db/create-test-db.sql
```

Run them:

```bash
docker compose exec php php artisan config:clear
docker compose exec php php vendor/bin/phpunit
```

Frontend: `npm run lint` and `npm run build` (includes the type check) in `paxmap-frontend`.

## Deployment (PROD)

PROD is an Apache web space with SSH access but without access to the virtual host, so all server rules live in `.htaccess` files. **Never change files on PROD by hand.** Every change goes through git (branch, review, `main`) and is pulled on the server, otherwise the next update overwrites it or breaks.

Backend:

```bash
# on the server, in the backend directory
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
```

Make a database backup first. `public/build` (admin panel theme) is part of the repository, so no Node.js is needed on the server. Run `view:clear` or `view:cache` as the web user, otherwise views compiled by another user can cause HTTP 500.

Frontend:

```bash
# on the build machine
cd paxmap-frontend
npm ci && npm run build
# upload the content of dist/ to the web root of map.example.org
```

Back up the existing `.htaccess` on the server first. The new one carries the security headers and the content security policy.

Changes to login, cookies or CORS have to go live in backend **and** frontend at the same time.

Check afterwards:

- `curl -sI https://map.paxtools.info/` shows `Content-Security-Policy`, `X-Content-Type-Options` and HSTS.
- `https://api.paxtools.info/anything.php` answers 403.
- By hand: Discord login, create a location, upload an image, vote, log out, backend login.

More details: [docs/security-plan.md](docs/security-plan.md) and [docs/upgrade-plan.md](docs/upgrade-plan.md).

## Project structure

```
app/                Laravel code: Filament resources, API controllers, policies
routes/api.php      API routes (routes/web.php: Discord login)
database/           migrations and seeders
public/build/       compiled admin theme (committed)
public/map_tiles/   map tiles, not part of the repository
docs/               security and upgrade plans
.docker/            Docker setup (nginx, PHP, MySQL)
```

## Contributing

- Work on a branch, never directly on `main`: `feature/…`, `fix/…`, `chore/…` or `docs/…`.
- Commit messages follow [Conventional Commits](https://www.conventionalcommits.org/): `type(scope): description` with `feat`, `fix`, `docs`, `test`, `refactor` or `chore`. Mark breaking changes with `!` or a `BREAKING CHANGE:` footer.
- Run the tests before you open a pull request. Add a test for a bug you fix.

## License

MIT, see [LICENSE](LICENSE).
