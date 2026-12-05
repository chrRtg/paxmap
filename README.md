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

artisan storage:link

## Tests
The tests use their own database `laravel_test`. Create it once:

    docker compose exec -T db mysql -uroot -proot < .docker/db/create-test-db.sql

Run the tests:

    docker compose exec php php artisan config:clear
    docker compose exec php php vendor/bin/phpunit

## Update

Full flush and clear any system component:
php artisan permission:cache-reset; php artisan route:clear; php artisan cache:clear; php artisan config:clear; php artisan filament:clear-cached-components;  php artisan filament:cache-components

## Use
Backend is available:
- dev: http://localhost:8008/admin/
- prod: https://api.paxtools.info/admin



### Update 'locales'
import po_fr.sql and po_de.sql
php artisan migrate

Update categories cat left join po_fr pd on cat.name = pd.source set cat.name_fr = pd.target;
Update categories cat left join po_de pd on cat.name = pd.source set cat.name_de = pd.target;


#02-25

ALTER TABLE `pdlocations` 
DROP FOREIGN KEY `pdlocations_category_id_foreign`;
ALTER TABLE `pdlocations` 
CHANGE COLUMN `category_id` `categorie_id` BIGINT UNSIGNED NOT NULL ,
DROP INDEX `pdlocations_category_id_foreign` ,
ADD INDEX `pdlocations_categorie_id_foreign` (`categorie_id` ASC) VISIBLE;
;
ALTER TABLE `pdlocations` 
ADD CONSTRAINT `pdlocations_categorie_id_foreign`
  FOREIGN KEY (`categorie_id`)
  REFERENCES `categories` (`id`);

ALTER TABLE categories DROP FOREIGN KEY categories_category_type_id_foreign;
ALTER TABLE categories DROP INDEX categories_category_type_id_slug_unique ;
ALTER TABLE category_types RENAME TO  categorytypes ;

ALTER TABLE categories ADD INDEX categories_category_type_id_foreign_idx (`category_type_id` ASC) VISIBLE;
ALTER TABLE categories  ADD CONSTRAINT `categories_category_type_id_foreign`
  FOREIGN KEY (`category_type_id`)
  REFERENCES `laravel`.`categorytypes` (`id`)
  ON DELETE CASCADE
  ON UPDATE NO ACTION;

ALTER TABLE categories DROP FOREIGN KEY `categories_category_type_id_foreign`;
ALTER TABLE categories CHANGE COLUMN `category_type_id` `categorytype_id` BIGINT UNSIGNED NOT NULL ;
ALTER TABLE categories ADD CONSTRAINT `categories_category_type_id_foreign`
  FOREIGN KEY (`categorytype_id`)
  REFERENCES `laravel`.`categorytypes` (`id`)
  ON DELETE CASCADE;
  
ALTER TABLE users ADD COLUMN `lastlogin` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`;


