# Sicherheitsreview PaxmaP: Befunde und Umsetzungsplan

## Context

Geprüft wurden Backend (`paxmap`), Frontend (`paxmap-frontend`), der Frontend-Login, die API-Berechtigungen und die Token-Übergabe (`atok`). Rein lesend, PROD wurde nicht angefragt. Befunde stammen aus Code-Analyse und lokaler DB, nicht aus Angriffsversuchen (nur das Link-Rendering wurde lokal mit node nachgestellt).

Entscheidungen:

- **Authentifizierung wird auf Variante B (Sanctum-SPA-Cookie) umgestellt** (Phase 3; Phase 1 und 2 sind unabhängig davon nötig und gehen voraus).
- Login nur über Discord (Admin-Panel behält Passwort-Login).
- Alle Subdomains von paxtools.info sind eigene.
- Location-Daten dürfen öffentlich sein.
- Jedes Discord-Konto darf mitmachen.

## Befunde

| # | Schwere | Befund | Ort |
| --- | --- | --- | --- |
| 1 | Kritisch | Offenes `POST /api/register`: `HasPanelShield` gibt jedem per HTTP angelegten User `panel_user` → Zugang zu `/admin` (Dashboard-Widgets ohne Rechteprüfung). Kein Rate-Limit. | `RegisterController`, `User.php` |
| 2 | Kritisch | Stored XSS: `location.description` geht roh in Leaflet (`bindTooltip` = jeder Marker, `divIcon` = Textlabels). Jeder Discord-User darf Locations anlegen. | `useBuildMapdata.js:233,261` |
| 3 | Hoch | Stored XSS in der Lightbox (`data-sub-html` mit Bildbeschreibung). | `ShowLocationImagesModalView.vue:126` |
| 4 | Hoch | `v-linkify` escaped `"` im `href`/`title` nicht → Attribut-Ausbruch (`http://a.com/"onmouseover="…`), nachgestellt. | `directives/linkify.ts` |
| 5 | Hoch | `public/xx.php` mit `phpinfo()` ist eingecheckt (zeigt Umgebung und auch HttpOnly-Cookies). | `public/xx.php` |
| 6 | Hoch | Token-Übergabe und -Lebenszyklus, siehe unten. | Socialite, Router, userstore |
| 7 | Mittel | Keine serverseitige Validierung: `categorie_id`/`map_id` beliebig, Text-Kategorien nur im FE auf Admins beschränkt, `description` unbegrenzt, `pdlocation_id` beim Upload ohne `exists`. | `PdlocationStoreRequest`, `update()`, `PdgalleryStoreRequest` |
| 8 | Mittel | Kein Rate-Limit auf der gesamten API (`throttle:api` ging beim Laravel-11-Umbau verloren). | `bootstrap/app.php` |
| 9 | Mittel | Rechte inkonsistent: Löschen fremder Locations prüft `delete_pdlocation` (FE: `delete_any_pdlocation`); Voting prüft `create_pdgalleryimage` statt `create_pdgalleryvoting`. | API-Controller |
| 10 | Niedrig | Token wird an Sanctum vorbei gelesen (`findToken` auf Cookie `pdtok`/Bearer, ignoriert Ablauf). | Location-/Gallery-Controller |
| 11 | Niedrig | `GET /api/pdlocations` liefert `user_id` an alle (gebraucht nur für Moderatoren). | `getLocations()` |
| 12 | Niedrig | Toasts mit `dangerouslyHTMLString`, `v-html` im Modal-Titel, CORS mit fest eingetragenen localhost-Origins, keine Security-Header/CSP, nginx führt jede `.php` unter `public/` aus, `.env.example` mit `APP_DEBUG=true`, alter Session-Datensatz in `database/dumps/filament_upd.sql`. | diverse |

Nebenbefund: `SocialiteController` entzieht bei jedem Discord-Login `panel_user` (Workaround zu #1) und nimmt damit auch echten Admins den Panel-Zugang.

In Ordnung: Discord-Zuordnung über `discord_id`, OAuth-State, `composer audit`/`npm audit` ohne Funde, Gallery-Upload (WebP-Neukodierung, User aus Auth), Filament-Uploads mit generierten Namen, GitHub-Repos nicht öffentlich. 40 Text-Locations und alle Beschreibungen lokal ohne HTML-Spuren.

## Bewertung der `atok`-Implementierung

Ablauf: Callback erzeugt Sanctum-Token → Redirect `/dclogin?dcid=rot13(token)` → Router speichert in `sessionStorage` → Bearer-Header.

- Gut: kein klassisches CSRF; funktioniert über Subdomains; Token endet im Browser mit dem Tab.
- Token steht in der URL (Browser-History, Access-Log von map.paxtools.info). rot13 schützt nicht.
- `/dclogin` übernimmt jedes Token aus der URL → ein Angreifer kann Opfer per Link in sein Konto einloggen.
- Token ist per JS lesbar; mit #2–#4 ist Kontoübernahme möglich, auch von Moderatoren/Admins.
- Token läuft nie ab (`expiration => null`), Logout im FE ruft die API nicht auf, jeder Login erzeugt ein neues. Lokal: 1112 Tokens, rund 1000 davon seit über 90 Tagen oder nie benutzt, ältestes von 06/2024.
- Token hat alle Rechte des Users (keine Abilities).

Die Annahme „Cookie müsste für Vue lesbar, also unsicher sein“ trifft nicht zu: ein HttpOnly-Session-Cookie sendet der Browser selbst. `map.` und `api.paxtools.info` sind **same-site**, Sanctum-SPA-Auth ist dafür vorgesehen. Wahrscheinliche Gründe des damaligen Scheiterns (im heutigen Code sichtbar): `statefulApi()` fehlt, `X-XSRF-TOKEN` fehlt in den CORS-Headern, FE sendet weder `credentials: 'include'` noch den CSRF-Header.

## Alternativen

| Variante | Sicherheit | Aufwand | Bewertung |
| --- | --- | --- | --- |
| A: Bearer behalten, härten (Einmal-Code statt Token in URL, an State gebunden; Ablauf; echtes Logout; Pruning) | Löst URL-, Injection- und Ablaufproblem; Token bleibt per XSS stehlbar | klein–mittel | Brauchbare Zwischenlösung |
| **B: Sanctum-SPA-Cookie** | Session HttpOnly, nichts stehlbar, serverseitig widerrufbar; CSRF durch Laravel | mittel, beide Repos | **Gewählt** |
| C: Eigener Token im HttpOnly-Cookie | wie B beim Diebstahl, CSRF-Schutz selbst zu bauen | mittel | Nachbau von B, nein |
| D: Reverse-Proxy, API unter `map.paxtools.info/api` | wie B, zusätzlich kein CORS, Host-only-Cookie | B + Serverumbau | Gute Ausbaustufe, jetzt nicht nötig |
| E: JWT / Passport / Discord-PKCE im SPA | Token wieder im JS, Widerruf schwieriger | hoch | Ungeeignet |

Restrisiken von B: Bei XSS kann weiterhin im Namen des Users gehandelt werden (daher zuerst XSS beheben). Das XSRF-Cookie gilt für `.paxtools.info` (vertretbar, da alle Subdomains eigene sind). Karte und `/admin` nutzen dasselbe Session-Cookie, aber getrennte Logins (siehe Phase 3).

## Umsetzung

Alle Phasen laufen in beiden Repos auf dem Branch `security-hardening`, je Phase eigene Commits.

### Phase 0 – sofort auf PROD

- `public/xx.php` löschen.
- User mit `panel_user` und per `/register` entstandene Konten (kein `discord_id`/`social_name`, echte oder fremde E-Mail) prüfen; Access-Logs auf `register`, `xx.php` ansehen.
- `APP_DEBUG=false` prüfen; Rolle `guest` prüfen; Locations/Bildtexte nach `<` und `"on` durchsuchen.

### Phase 1 – Kritisches schließen (beide Repos)

Status: umgesetzt am 05.12.2026, ausgerollt und getestet am 06.12.2026. Zusätzlich behoben: lightGallery übernimmt auch den `alt`-Text unescaped ins eigene Markup (`ShowLocationImagesModalView.vue`). Die XSS-Fälle wurden im Browser geprüft; mit dem alten Frontend lösen sie aus, mit dem neuen nicht.

Offen (niedrig): `vue3-simple-typeahead` rendert Kategorienamen als HTML; diese kann nur das Backend ändern.

Backend:

- `public/xx.php` entfernen.
- Routen und Methoden `register`/`login` entfernen.
- `User`: `HasPanelShield` durch eigenes `canAccessPanel()` ersetzen (`super_admin` oder `panel_user`); `removeRole('panel_user')` im `SocialiteController` entfernen. Bestehende Zuweisungen vorher prüfen.

Frontend:

- Escape-Helfer in `useStringUtils.ts`; anwenden in `useBuildMapdata.js` (Tooltip, divIcon) und beiden Lightbox-`subHtml` (`ShowLocationImagesModalView.vue`, `viewDetailPanel.vue`).
- `linkify.ts`: Attribute inklusive Anführungszeichen escapen.
- `v-html`-Titel durch `{{ }}` ersetzen, `dangerouslyHTMLString: false` (Locale-Texte enthalten kein HTML).
- Passwortformular in `LoginModalView.vue` und `login()` in `useUserRegister.ts` entfernen.

### Phase 2 – API härten (Backend)

Status: umgesetzt am 05.12.2026, ausgerollt und getestet am 06.12.2026. Limits pro Minute und User (Besucher: pro IP): API gesamt 120, Schreibzugriffe zusätzlich 30, Discord-Login 10 pro IP. Beschreibungen von Locations sind auf 255 Zeichen begrenzt (Spaltengröße), auch in den Eingabefeldern des Frontends.

Vor dem Ausrollen auf PROD prüfen:

- Rollen mit `delete_pdlocation` ohne `delete_any_pdlocation` können keine fremden Locations mehr löschen.
- Abstimmen braucht `create_pdgalleryvoting` statt `create_pdgalleryimage`.
- Steht ein Reverse-Proxy oder CDN vor der API, müssen Trusted Proxies konfiguriert sein, sonst teilen sich alle Besucher ein Limit.

Offen (niedrig): `GET /api/pdgallery` nennt weiterhin die User-ID zum Uploader.

- `PdlocationStoreRequest` + neue Update-Request: `lon`/`lat` numeric, `categorie_id` exists+enabled, `map_id`/`pdserver_id` exists, `description` string max 4000; Text-Kategorien (Anlegen und Ändern) nur mit `delete_any_pdlocation`. Upload: `pdlocation_id` exists.
- Fremde Locations löschen: `delete_any_pdlocation`. Voting: `create_pdgalleryvoting`. Beides vorher gegen die Rollen auf PROD abgleichen.
- `RateLimiter::for('api')` + `throttleApi()`; engeres Limit für Schreibrouten und Discord-Login.
- `findToken`-Blöcke durch `auth('sanctum')->user()` ersetzen.
- `user_id` nur für User mit `delete_any_pdlocation` ausliefern (Anzeige in `MapInfoTooltip.vue`); `iamowner` bleibt.

### Phase 3 – Umstellung auf Sanctum-SPA-Cookie (beide Repos)

Status: umgesetzt am 05.12.2026, ausgerollt und getestet am 06.12.2026. Im Browser geprüft (lokal, Session über den Panel-Login erzeugt, da Discord nicht automatisierbar ist): CSRF wird erzwungen, das Session-Cookie ist für JavaScript nicht lesbar, ein veraltetes CSRF-Token wird erneuert, Logout beendet die Session. Der echte Discord-Login wurde nach dem Deployment von Hand getestet.

Deployment (Backend und Frontend gleichzeitig):

1. `.env` auf PROD: `SESSION_DOMAIN=.paxtools.info`, `SESSION_SECURE_COOKIE=true`, `SANCTUM_STATEFUL_DOMAINS=map.paxtools.info`, `FRONTEND_URL=https://map.paxtools.info`. Jede Variable darf nur einmal vorkommen, sonst gewinnt die letzte.
2. Zusätzlich `SESSION_COOKIE` umbenennen (z. B. `paxmap_session`): Alte Cookies ohne Domain-Angabe kollidieren sonst mit den neuen.
3. `php artisan migrate` (löscht alle API-Tokens), danach `php artisan optimize:clear`.
4. Frontend neu bauen und ausrollen.
5. Discord-Login, Anlegen einer Location, Bild-Upload und Logout testen.

Folgen: Alle User melden sich neu an. Ein Login in der Karte hält 30 Tage; Logout beendet das „angemeldet bleiben“ auf allen Geräten.

Getrennte Logins (Vorgabe): Das Backend kennt nur Name und Passwort (Guard `web`), die Karte nur Discord (Guard `spa`, nur dieser gilt für die API). Beide können im selben Browser nebeneinander bestehen, Login und Logout des einen berühren den anderen nicht. Ausnahme: Ist es dasselbe Konto, verfällt beim Logout auch das „angemeldet bleiben“ der anderen Seite. Der Datenschutzhinweis im Frontend (`viewImprint.vue`) sollte die Session- und CSRF-Cookies nennen.

Backend:

- `bootstrap/app.php`: `$middleware->statefulApi()`.
- Discord-Routen nach `routes/web.php` mit unveränderten URLs `/api/auth/discord[/callback]` (nur `web`-Middleware, keine doppelte Session).
- Callback: Login im eigenen Guard `spa`, Session regenerieren, Redirect auf `/dclogin` ohne Token; kein `createToken` mehr. Remember-Dauer in `config/auth.php` auf 30 Tage.
- `POST /api/logout`: Guard-Logout, Session invalidieren, CSRF-Token erneuern (`currentAccessToken()->delete()` entfällt).
- `config/cors.php`: `X-XSRF-TOKEN` erlauben, Origins nur aus env.
- Migration: alle `personal_access_tokens` löschen.
- Env PROD: `SESSION_DOMAIN=.paxtools.info`, `SESSION_SECURE_COOKIE=true`, `SANCTUM_STATEFUL_DOMAINS=map.paxtools.info`, `FRONTEND_URL=https://map.paxtools.info`. Lokal: `SESSION_DOMAIN=null`, `SANCTUM_STATEFUL_DOMAINS=localhost:5002`. `.env.example` nachziehen, `APP_DEBUG=false`.

Frontend:

- Neuer `apiFetch`-Helfer: `credentials: 'include'`, `Accept: application/json`, bei Schreibzugriffen `X-XSRF-TOKEN` aus dem Cookie (vorher `/sanctum/csrf-cookie`), einmaliger Retry bei 419, bei 401 User leeren.
- Verwenden in `useUserRegister.ts`, `useMultiFetch.ts`, `useMapCRUD.js`, `viewGallery.vue`; Uppy in `useImageUploadWithUppy.ts` mit `withCredentials` und CSRF-Header.
- `userstore.js`: `atok` entfernen (alten sessionStorage-Eintrag löschen). Beim App-Start still `GET profile`; Willkommens-Toast nur nach `/dclogin`.
- Router `/dclogin` nimmt kein Token mehr an; `rot13` entfällt.
- Logout ruft `POST logout`; doppelte `logout`/`clearUser` in `useLoginRequired.ts` zusammenführen.

### Phase 4 – Header

Status: umgesetzt am 05.12.2026, ausgerollt und getestet am 06.12.2026. PROD läuft auf Apache 2. Lokal in einem Apache-2.4-Container geprüft: Die Regeln der API sperren fremde PHP-Dateien, und die Karte lief mit scharf geschalteter vollständiger CSP ohne Verstöße (Discord-Avatare ausgenommen, der Testuser hatte keinen).

Auf PROD (Webspace ohne VirtualHost-Zugriff, mit SSH; alles läuft über `.htaccess`):

1. API (`api.paxtools.info`): Die Regeln stehen in `public/.htaccess` und wirken mit dem Deployment. Prüfen, ob unter `public/` noch eigene PHP-Skripte liegen, die erreichbar bleiben sollen; sie liefern jetzt 403.
2. Karte (`map.paxtools.info`): Die Header stehen in `public/.htaccess` des Frontends, jeder Build bringt die Datei mit. Vorher die vorhandene Datei auf PROD sichern.
3. Kontrolle: `curl -sI https://map.paxtools.info/` zeigt die Header; `https://api.paxtools.info/irgendwas.php` liefert 403. Fehlen die Header, ist `mod_headers` auf dem Webspace nicht aktiv.
4. Erledigt (06.12.2026): Nach der Beobachtung ohne CSP-Meldungen ist die vollständige Richtlinie als `Content-Security-Policy` scharf geschaltet, der Report-Only-Header entfällt. Nach dem Ausrollen einmal alle Bereiche prüfen (inklusive Discord-Avatare).

HSTS wird nur bei HTTPS-Anfragen gesendet, die Apache selbst terminiert, und gilt ohne `includeSubDomains`.

- map.paxtools.info: CSP, zunächst als Report-Only, seit 06.12.2026 scharf (`default-src 'self'`; `connect-src` api.paxtools.info und Iconify; `img-src` zusätzlich `data:`, `blob:`, cdn.discordapp.com; `frame-ancestors 'none'`), `nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, HSTS.
- PHP-Ausführung nur für `index.php` (`.docker/nginx/default.conf`; PROD-Webserver entsprechend).

## Verifikation

- PHPUnit (nur DB `laravel_test`): register/login → 404; neuer User ohne Panel-Zugang; Validierung und Text-Kategorie-Regel; Lösch-/Voting-Rechte; Throttle; Discord-Callback erzeugt Session, Redirect ohne Token; stateful Request mit `Origin` liefert Profil; Logout beendet Session. Bestehende Tests mit `asApiUser` anpassen.
- CSRF greift in PHPUnit nicht (`runningUnitTests`): zusätzlich Browser-Smoke gegen den lokalen Stack aus einem git-worktree auf eigenem Port (5002 bleibt unberührt): Login, Profil, Anlegen/Ändern/Löschen, Upload, Voting, Logout; Schreibzugriff ohne CSRF-Header → 419; `document.cookie` enthält kein Session-Cookie.
- XSS: Locations/Bilder mit `<img src=x onerror=…>` und `http://a.com/"onmouseover="…` anlegen; muss als Text erscheinen. Testdaten und Dateien danach entfernen.
- `npm run build` + `vite preview`, danach `php artisan view:clear`.

## Deployment

Phase 1 und 2 sind unabhängig einspielbar. Phase 3 muss Backend und Frontend gleichzeitig ausrollen; alle User melden sich neu an.
