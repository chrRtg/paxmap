<h1 align="center">Pax Dei Map</h1>
<h3 align="center">... it begun with a map</h3>

## License

The Project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


## Install
composer update

create mysql user/password
CREATE DATABASE paxmap;
CREATE USER 'paxmap'@'%' IDENTIFIED BY 'paxmap';
GRANT ALL PRIVILEGES ON paxmap . * TO 'paxmap'@'%';
FLUSH PRIVILEGES;

laravel .env konfigurieren

## Update

php artisan permission:cache-reset
php artisan view:clear
php artisan view:cache

### Update 'locales'
import po_fr.sql and po_de.sql
php artisan migrate

Update categories cat left join po_fr pd on cat.name = pd.source set cat.name_fr = pd.target;
Update categories cat left join po_de pd on cat.name = pd.source set cat.name_de = pd.target;