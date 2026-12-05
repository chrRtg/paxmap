# Upgrade-Plan: Laravel, Composer- und npm-Pakete

Stand: 05.12.2026, Branch `chore/dependency-update`

## Ausgangslage

| | Befund |
|---|---|
| Laufzeit (Docker) | PHP 8.5, MySQL 8.4, Node 26 |
| `composer audit` | 120 Meldungen in 26 Paketen (u. a. Laravel, Filament, Guzzle) |
| `npm audit` | 20 Meldungen (2 kritisch, 12 hoch, 6 mittel) |
| Tests | 43 grün, 3 übersprungen (bekannte Fehler) |

| Komponente | Installiert | Ziel |
|---|---|---|
| laravel/framework | 12.41.1 | 13.45 |
| filament/filament | 3.3.45 | 5.12 |
| livewire/livewire | 3.7 | 4.4 |
| bezhansalleh/filament-shield | 3.9.10 | 4.3.1 |
| guava/filament-modal-relation-managers | 1.4.0 | 3.1.1 |
| spatie/laravel-permission | 6.23 | 8.5 |
| intervention/image(-laravel) | 3.11 / 1.5 | 4 |
| flowframe/laravel-trend | 0.4 | 0.5 |
| laravel/tinker | 2.10 | 3.2 |
| phpunit/phpunit | 11.5 | 12.5 |
| tailwindcss | 3.4 | 4.3 |
| vite / laravel-vite-plugin | 6.4 / 1.2 | 8.4 / 3.2 |

## Stand der Umsetzung

- **Phase 0 und 1 erledigt** (05.12.2026): Laravel 12.75.0, Filament 3.3.60, Livewire 3.8.13. `composer audit` ohne Meldungen. `npm audit`: 2 mittlere Meldungen (`postcss-selector-parser` über `@tailwindcss/typography`), offen bis zum Tailwind-4-Schritt in Phase 3.
- **Phase 2 erledigt** (05.12.2026, Branch `chore/dependency-major-updates`): intervention/image 4 und image-laravel 4, tinker 3.2, laravel-trend 0.5, PHPUnit 12.5, Debugbar 4 (Paket heißt jetzt `fruitcake/laravel-debugbar`). Neuer Test für die Dashboard-Diagramme.
- **Phase 3 umgesetzt** (05.12.2026, Branch `chore/filament-4`), Abnahme von Hand steht aus: Filament 4.17.4, Shield 4.3.1, guava 2.0, Tailwind 4, Vite 8, laravel-vite-plugin 3. `npm audit` und `composer audit` ohne Meldungen.
  - Berechtigungsnamen bleiben unverändert (`FilamentShield::buildPermissionKeyUsing` in `AppServiceProvider`). `shield:generate` und `shield:setup` nicht ausführen.
  - Die kopierte `RoleResource` ist entfallen, es gilt die des Pakets.
  - `config/filament.php` setzt die Upload-Disk auf `public`; eine `.env`-Änderung ist nicht nötig.
  - Tabellenfilter greifen in Filament 4 erst nach "Anwenden" (Standardverhalten beibehalten).
- **Phase 3 abgenommen und in `main`** (05.12.2026).
- **Phase 4 abgenommen und in `main`** (05.12.2026, Branch `chore/filament-5`): Filament 5.12.4, Livewire 4.4.11, guava 3.1.1. Das Upgrade-Skript hat keinen Code geändert.
  - Livewire-Adressen heißen jetzt `/livewire-{hash}/…` (aus `APP_KEY` abgeleitet). Die nginx-Konfiguration im Repo braucht keine Änderung; Regeln auf dem Server (Firewall, Proxy, Cache) auf `/livewire/` prüfen.
- **Phase 5 umgesetzt** (05.12.2026, Branch `chore/laravel-13`), Abnahme von Hand steht aus: Laravel 13.45.0, spatie/laravel-permission 8.5.2, Guzzle 8, Symfony 8. `composer audit` und `npm audit` ohne Meldungen. Keine Migration nötig.
  - Mindestens PHP 8.4.1 (Symfony 8); `composer.json` verlangt `^8.5`.
  - `session.serialization` = `php`, damit bestehende Sitzungen gültig bleiben. `cache.serializable_classes` = `false`.
  - `VerifyCsrfToken`/`ValidateCsrfToken` durch `PreventRequestForgery` ersetzt (`AdminPanelProvider`, `config/sanctum.php`).
  - Session-Cookie und Cache-Präfix bleiben unverändert (veröffentlichte Konfigurationsdateien).
  - `artisan`-Befehle und php-fpm (`www-data`) teilen sich `storage/framework/views`. Kompiliert ein anderer Benutzer die Views, kann es im Web zu `touch(): Utime failed` (HTTP 500) kommen. Abhilfe: `php artisan view:clear` bzw. `view:cache` als Web-Benutzer ausführen. Die Tests nutzen ein eigenes Verzeichnis.
- Scheitert `composer update` am SSH-Zugriff auf den Discord-Fork, ist meist das anonyme GitHub-API-Limit erreicht. Abhilfe: im Composer-Home `config --global use-github-api false` (oder ein GitHub-Token hinterlegen).
- Die Tabelle "Ausgangslage" beschreibt den Stand davor.

## Abhängigkeiten, die die Reihenfolge bestimmen

- `guava/filament-modal-relation-managers`: 1.4 läuft nur bis Laravel 12 (Filament 3), 2.0 ebenfalls (Filament 4). Erst 3.x erlaubt Laravel 13 und verlangt Filament 5. **Also: Filament 4, dann Filament 5, dann Laravel 13.**
- `althinect/filament-spatie-roles-permissions`: 2.x läuft nicht mit Laravel 13. Das Plugin ist in `AdminPanelProvider` nur importiert, nicht registriert, und kann voraussichtlich entfallen.
- Filament 4 verlangt für das eigene Theme Tailwind 4.1+.
- `spatie/laravel-permission` 7/8 geht erst mit Shield 4 (also ab Filament 4).
- PHPUnit 13 verlangt PHP 8.4.1+. Ziel ist vorerst 12.

## Vorab zu klären

1. **Produktionsserver:** läuft mit PHP 8.5 (bestätigt). `composer.json` erhält `config.platform.php` = `8.5.0`.
2. **Deployment:** Wie werden `vendor/` und Assets ausgeliefert? `public/build` ist eingecheckt und muss nach Frontend-Änderungen neu gebaut und committet werden.
3. **Bekannte Fehler** werden nach Abschluss der Upgrades behoben (Entscheidung vom 05.12.2026):
   - ~~Discord-Login ordnet Konten nur über den Benutzernamen zu~~ Behoben (05.12.2026, Branch `fix/discord-login-identity`): Zuordnung über `users.discord_id`. Deployment braucht `php artisan migrate`. Die Migration übernimmt die ID aus der Avatar-URL; Gäste ohne Avatar werden beim nächsten Login einmalig über den Namen verknüpft, Konten mit weiteren Rechten nie (ID dann im Backend am Benutzer eintragen).
   - ~~`paxmap:delete-pdlocation-orphans` löscht auch Galeriebilder.~~ Behoben (05.12.2026): Der Befehl löscht nur nicht mehr von einer Kategorie verwendete Icons. Beim Löschen einer Location werden ihre Galeriebilder, Bewertungen, Dateien und "Discovered"-Einträge mitgelöscht.
   - ~~`PdgalleryController::store()` übernimmt `user_id` aus der Anfrage.~~ Behoben (05.12.2026): Es zählt der angemeldete Benutzer; ein mitgesendetes `user_id` wird ignoriert.
   - ~~Im Backend lässt sich keine Location anlegen.~~ Locations werden nur im Frontend angelegt; der Anlege-Button im Backend ist entfernt (05.12.2026).
   - ~~Mehrere Policies prüfen Namen wie `delete-any_pdlocation`, gespeichert ist `delete_any_pdlocation`~~ Behoben (05.12.2026, Branch `fix/permission-names`): Policies nutzen die Unterstrich-Schreibweise. Die Migration überträgt Zuweisungen von Bindestrich-Namen, löscht diese sowie ungenutzte Einträge des Guards `api` und legt fehlende Namen an, ohne sie zuzuweisen. Deployment braucht `php artisan migrate`.

## Arbeitsweise

Jede Phase endet mit der Abnahme (unten) und eigenen Commits (Conventional Commits). Die Phasen 1 und 2 können einzeln nach `main` und produktiv gehen.

Composer im Container immer so aufrufen, damit keine root-eigenen Dateien entstehen:

```bash
docker compose exec --user 1000:33 -e HOME=/tmp -e COMPOSER_HOME=/tmp/composer php composer <befehl>
```

---

## Phase 0: Aufräumen

Weniger Pakete, weniger Konflikte. Vor dem Entfernen jeweils per Suche bestätigen, dass nichts davon benutzt wird.

- Composer entfernen: `laravel/breeze`, `laravel/dusk`, `laravel/sail`, `spatie/laravel-ignition`, `althinect/filament-spatie-roles-permissions` (samt `config/filament-spatie-roles-permissions.php`).
- Toten Code entfernen: `routes/auth.php` und `app/Http/Controllers/Auth/*` (verweisen auf nicht vorhandene Views), zugehörige Requests und View-Komponenten; `app/Http/Kernel.php`, `app/Console/Kernel.php` und ungenutzte Middleware prüfen (Struktur vor Laravel 11).
- npm entfernen: `concurrently`, `postcss-nesting` (nirgends konfiguriert).
- `resources/js/*`, `resources/css/app.css` und `axios` prüfen: Es wurde keine `@vite`-Einbindung in den Views gefunden.

## Phase 1: Sicherheitsupdates ohne Major-Sprünge (dringend)

```bash
composer update -W
npm update && npm audit fix
npm run build
```

- Erwartet: Laravel 12.75, Filament 3.3.60 und neuere Guzzle-, Symfony- und CommonMark-Versionen.
- `php artisan filament:upgrade` läuft über das Composer-Skript; geänderte Dateien unter `public/` prüfen.
- Danach `composer audit` und `npm audit`; verbleibende Meldungen notieren.
- `socialiteproviders/discord` (eigener Fork, `dev-chr`) kann dabei auf einen neueren Commit wechseln: Diff in `composer.lock` prüfen, Discord-Login testen.

## Phase 2: Unabhängige Major-Updates

- `intervention/image-laravel` ^4 (zieht `intervention/image` 4). API-Änderungen in `PdgalleryController::store()` (`Image::read`, `scaleDown`, `toWebp`); abgedeckt durch `GalleryApiTest`.
- `laravel/tinker` ^3, `flowframe/laravel-trend` ^0.5, `barryvdh/laravel-debugbar` ^4, `phpunit/phpunit` ^12.

## Phase 3: Filament 4 und Tailwind 4

Der aufwendigste Schritt. Vorher Datenbank sichern.

```bash
composer require filament/upgrade:"^4.0" -W --dev
vendor/bin/filament-v4          # ausgegebene Befehle ausführen
composer require guava/filament-modal-relation-managers:"^2.0" bezhansalleh/filament-shield:"^4.3.1" -W
composer remove filament/upgrade --dev
npx @tailwindcss/upgrade
```

Das Upgrade-Skript braucht laut Anleitung PHPStan 2 oder Larastan 3.

**Shield 4, höchstes Risiko:** Version 4 ist neu geschrieben und erzeugt standardmäßig andere Berechtigungsnamen (`:` als Trenner, PascalCase). Die API prüft fest auf `create_pdlocation`, `update_pdlocation`, `delete_pdlocation` und `create_pdgalleryimage`, und diese Namen stehen in der Produktionsdatenbank.
- Das bisherige Format beibehalten (Konfiguration bzw. `FilamentShield::buildPermissionKeyUsing`).
- Nicht `shield:setup --fresh` ausführen.
- Eigene `RoleResource` und Policies mit der neuen Version abgleichen.
- **Vorher** einen Test ergänzen, der mit den echten Berechtigungsnamen eine Nicht-Super-Admin-Rolle in API und Backend prüft. Die jetzigen Tests würden eine Umbenennung nicht bemerken.

**Weitere Prüfpunkte:**
- `App\Filament\Auth\Login`: Basisklasse und Formular-API ändern sich.
- `.env`: `FILAMENT_FILESYSTEM_DISK=public` setzen, sonst greift `FILESYSTEM_DISK=local` und Uploads (Kategorie-Icons) landen am falschen Ort.
- Tabellenfilter sind verzögert, `unique()` ignoriert den aktuellen Datensatz, `Grid`/`Section` sind nicht mehr volle Breite, URL-Parameter heißen anders.
- Theme: `resources/css/filament/admin/theme.css` auf `@source` umstellen, beide `tailwind.config.js` ablösen.
- Frontend: `vite` ^8, `laravel-vite-plugin` ^3, `@tailwindcss/vite`; `autoprefixer`, `postcss` und `postcss.config.js` entfallen.

## Phase 4: Filament 5 und Livewire 4

```bash
composer require filament/upgrade:"^5.0" -W --dev
vendor/bin/filament-v5          # ausgegebene Befehle ausführen
composer require guava/filament-modal-relation-managers:"^3.1" -W
composer remove filament/upgrade --dev
```

- Livewire-4-Anleitung lesen: https://livewire.laravel.com/docs/4.x/upgrading (für diesen Plan nicht ausgewertet).
- Widgets, Relation Manager in Modals und Login erneut prüfen.

## Phase 5: Laravel 13

- `composer.json`: `php` ^8.3, `laravel/framework` ^13, dann `composer update -W`.
- `spatie/laravel-permission` ^8 mit Migrationshinweisen des Pakets.
- Prüfpunkte aus der Upgrade-Anleitung:
  - `SESSION_COOKIE` und `CACHE_PREFIX` explizit setzen (neue Standardwerte).
  - Session-Serialisierung auf `php` lassen oder in Kauf nehmen, dass alle Sitzungen verfallen.
  - `cache.serializable_classes` ist neu und standardmäßig `false`; Cache-Inhalte mit Objekten prüfen (Berechtigungs-Cache, Widgets).
  - `VerifyCsrfToken` heißt `PreventRequestForgery` (`AdminPanelProvider`).

---

## Abnahme je Phase

1. `php vendor/bin/phpunit` ist grün.
2. `php artisan about`, `php artisan migrate:status`, keine neuen Deprecations im Log.
3. `npm run build` läuft.
4. Von Hand mit Produktivdaten: Login ins Backend (Name und E-Mail), jede Ressource anlegen, bearbeiten, löschen, Relation Manager im Modal, Dashboard-Widgets, Rollenverwaltung, Icon-Upload.
5. Mit dem Frontend (`localhost:5002`): Discord-Login, Karte, Location anlegen, Bild hochladen, abstimmen.
6. `composer audit` und `npm audit` vergleichen.

## Rollback

Pro Phase ein Commit-Stand: `git checkout <stand>`, dann `composer install`, `npm ci`, `php artisan optimize:clear`. Bei Datenänderungen (Shield, Permission) zusätzlich den Datenbank-Dump zurückspielen.

## Quellen

- https://laravel.com/docs/13.x/upgrade
- https://filamentphp.com/docs/4.x/upgrade-guide
- https://filamentphp.com/docs/5.x/upgrade-guide
- https://tailwindcss.com/docs/upgrade-guide
- https://github.com/bezhanSalleh/filament-shield

Versionsgrenzen stammen aus `composer outdated`, `npm outdated` und den Metadaten von Packagist.
