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

