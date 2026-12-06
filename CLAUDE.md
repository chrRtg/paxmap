# PaxmaP – Hinweise für Claude (Backend und Frontend)

Zwei Repos, ein Projekt:

- **Backend** (dieses Repo, `paxmap`): Laravel 13, Filament 5 (Admin-Panel), Livewire 4, API für die Karte. Läuft auf `api.paxtools.info`.
- **Frontend** (`../paxmap-frontend`): Vue 3, Vite, Pinia, Tailwind 4, shadcn-vue, Leaflet. Läuft auf `map.paxtools.info`.

Weiterführende Pläne und der Stand der Umsetzung stehen in `docs/security-plan.md` und `docs/upgrade-plan.md`. Dort nachlesen, bevor Auth, Berechtigungen oder Abhängigkeiten angefasst werden.

## Konventionen

- Commit-Nachrichten als Conventional Commits (`type(scope): description`, Breaking Changes mit `!`). Das gilt in beiden Repos.
- Dokumentation in `docs/` ist deutsch, Code und Commit-Nachrichten englisch.
- Bekannte Fehler wurden bewusst erst nach den Upgrades behoben (Entscheidung vom 05.12.2026).

## Backend

Docker-Stack: `php`, `nginx` (Port 8008), `db` (MySQL 8.4), siehe `docker-compose.yml`.

Composer immer so aufrufen, damit keine root-eigenen Dateien entstehen:

```bash
docker compose exec --user 1000:33 -e HOME=/tmp -e COMPOSER_HOME=/tmp/composer php composer <befehl>
```

Tests (eigene DB `laravel_test`, einmal anlegen mit `.docker/db/create-test-db.sql`, siehe README):

```bash
docker compose exec php php artisan config:clear
docker compose exec php php vendor/bin/phpunit
```

Fallen:

- **Berechtigungsnamen bleiben im Format `create_pdlocation` (Unterstrich).** `FilamentShield::buildPermissionKeyUsing` in `AppServiceProvider` erzwingt das. `shield:generate` und `shield:setup` **nicht** ausführen, sie würden die Namen ändern. Die API prüft fest auf diese Namen.
- `public/build` ist eingecheckt. Nach Änderungen an Assets `npm run build` ausführen und das Ergebnis mit committen.
- `artisan` und php-fpm (`www-data`) teilen sich `storage/framework/views`. Kompiliert ein anderer Benutzer die Views, kann es `touch(): Utime failed` (HTTP 500) geben. Abhilfe: `view:clear` bzw. `view:cache` als Web-Benutzer.
- Livewire-Adressen heißen `/livewire-{hash}/…` (aus `APP_KEY` abgeleitet). `APP_KEY` auf PROD nie ändern.
- Scheitert `composer update` am SSH-Zugriff auf den Discord-Fork, ist meist das GitHub-API-Limit erreicht: `config --global use-github-api false`.
- `public/` darf außer `index.php` keine ausführbaren PHP-Dateien enthalten; `public/.htaccess` sperrt sie mit 403.

## Authentifizierung (wichtig)

- **Karte (SPA):** nur Discord-Login, Sanctum-SPA-Cookie (Guard `spa`, nur dieser gilt für die API). Es gibt keine API-Tokens und kein `/register` oder Passwort-Login in der Karte.
- **Backend (Filament):** nur Name und Passwort (Guard `web`).
- Beide Logins sind getrennt und können im selben Browser nebeneinander bestehen. Zugang zum Panel hat nur `super_admin` oder `panel_user` (`User::canAccessPanel()`).
- Discord-Konten werden über `users.discord_id` zugeordnet, nicht über den Namen.
- Schreibzugriffe im Frontend gehen über den `apiFetch`-Helfer (CSRF-Header, Retry bei 419). Nicht direkt `fetch` oder `axios` verwenden.
- Rate-Limits der API: gesamt 120/min, Schreibzugriffe zusätzlich 30/min, Discord-Login 10/min pro IP.

## Frontend (`../paxmap-frontend`)

Node 24 LTS (oder 22.22.2+, 26+).

```bash
npm install
npm run dev          # Entwicklungsserver
npm run build        # Type-Check und Produktions-Build nach dist/
npm run lint
npm run format
```

Hinweise:

- Benutzerinhalte (Locations, Bildtexte, Kategorienamen) nie ungeprüft als HTML ausgeben. Escape-Helfer in `useStringUtils.ts` nutzen, kein `v-html` für Daten aus der API.
- URLs stehen in `.env.production` und `.env.development` (`VITE_API_URL`, `VITE_MAPTILES_URL`, `VITE_BASE_URL`). Die Hosts in der CSP (`public/.htaccess`) müssen dazu passen.
- Kacheln außerhalb des Kartenbereichs existieren nicht; die 404 bzw. die ORB-Meldungen in der Konsole sind erwartet.

## Deployment auf PROD

PROD ist ein Apache-Webspace mit SSH, ohne VirtualHost-Zugriff. Alle Server-Regeln laufen über `.htaccess` (Backend: `public/.htaccess`, Frontend: `public/.htaccess`, kommt mit jedem Build in `dist/`).

Backend und Frontend gehören bei Änderungen an Auth, Cookies oder CORS **gleichzeitig** ausgerollt.

Backend:

1. DB-Backup, dann Code ausrollen und `composer install --no-dev`.
2. `.env` prüfen (jede Variable nur einmal): `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DOMAIN=.paxtools.info`, `SESSION_SECURE_COOKIE=true`, `SESSION_COOKIE=paxmap_session`, `SANCTUM_STATEFUL_DOMAINS=map.paxtools.info`, `FRONTEND_URL=https://map.paxtools.info`.
3. `php artisan migrate`, danach `php artisan optimize:clear`.
4. Als Web-Benutzer `view:clear` bzw. `view:cache`.

Frontend: `npm run build`, `dist/` hochladen. Vorher die `.htaccess` auf PROD sichern.

Kontrolle nach dem Rollout:

- `curl -sI https://map.paxtools.info/` zeigt `Content-Security-Policy` (genau ein Header), `nosniff`, HSTS und `Referrer-Policy`.
- `https://api.paxtools.info/irgendwas.php` liefert 403.
- Von Hand: Discord-Login, Location anlegen, Bild-Upload, Abstimmen, Logout, Backend-Login, Discord-Avatare.

## Geheimnisse

`.env`-Dateien enthalten DB-Passwort, `APP_KEY` und Discord-Secret. Nie committen, nie in Logs, Commits oder Dokumente übernehmen.
