<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Existing installations already have this schema. Returning here only
        // records the migration as executed.
        if (Schema::hasTable('users')) {
            return;
        }

        Schema::create('cache', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('categorytype_id')->index('categories_category_type_id_foreign_idx');
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('description')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->integer('weight')->default(0);
            $table->boolean('enabled')->default(true)->index('enabled_idx');
            $table->string('type', 20)->default('location')->index();
            $table->boolean('public')->default(false)->index('public_idx');
            $table->timestamps();
            $table->string('name_de')->nullable();
            $table->string('name_fr')->nullable();
            $table->string('name_es')->nullable();
            $table->string('name_pl')->nullable();
            $table->string('file')->nullable();
        });

        Schema::create('categorytypes', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('machine_name', 64)->unique('category_types_machine_name_unique');
            $table->boolean('is_flat')->default(false);
            $table->timestamps();
            $table->boolean('mapspecific')->default(false);
            $table->string('name_de')->nullable();
            $table->string('name_fr')->nullable();
            $table->string('name_es')->nullable();
            $table->string('name_pl')->nullable();
            $table->integer('order')->default(0);
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('maps', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('name');
            $table->string('machinename', 80);
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('disk', 32);
            $table->string('directory');
            $table->string('filename');
            $table->string('extension', 32);
            $table->string('mime_type', 128);
            $table->string('aggregate_type', 32)->index();
            $table->unsignedInteger('size');
            $table->string('variant_name')->nullable();
            $table->unsignedBigInteger('original_media_id')->nullable()->index('media_original_media_id_foreign');
            $table->timestamps();
            $table->text('alt');

            $table->unique(['disk', 'directory', 'filename', 'extension']);
        });

        Schema::create('mediables', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->unsignedBigInteger('media_id');
            $table->string('mediable_type');
            $table->unsignedBigInteger('mediable_id');
            $table->string('tag')->index();
            $table->unsignedInteger('order')->index();

            $table->index(['mediable_id', 'mediable_type']);
            $table->index(['mediable_type', 'mediable_id']);
            $table->primary(['media_id', 'mediable_type', 'mediable_id', 'tag']);
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('menu_id')->index('menu_items_menu_id_foreign');
            $table->string('name');
            $table->string('uri')->nullable();
            $table->string('description')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->integer('weight')->default(0);
            $table->boolean('enabled')->default(true);
            $table->text('icon')->nullable();
            $table->timestamps();
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('machine_name', 64)->unique();
            $table->timestamps();
        });

        Schema::create('model_has_categories', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->unsignedBigInteger('category_id')->index('model_has_categories_category_id_foreign');
            $table->string('category_item_type')->nullable();
            $table->unsignedBigInteger('category_item_id')->nullable();

            $table->index(['category_item_type', 'category_item_id']);
        });

        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->unsignedBigInteger('permission_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');

            $table->index(['model_id', 'model_type']);
            $table->primary(['permission_id', 'model_id', 'model_type']);
        });

        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');

            $table->index(['model_id', 'model_type']);
            $table->primary(['role_id', 'model_id', 'model_type']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('pddiscoveredlocations', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('location_id')->index('pddiscoveredlocations_pdlocation_id_foreign');
            $table->unsignedBigInteger('user_id')->index('pddiscoveredlocations_user_id_foreign');
            $table->unsignedBigInteger('clan_id')->nullable();
            $table->timestamps();
        });

        Schema::create('pdgallerycategories', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('slug')->unique();
            $table->string('name_en')->nullable();
            $table->string('name_de')->nullable();
            $table->string('name_fr')->nullable();
            $table->string('name_es')->nullable();
            $table->string('name_pl')->nullable();
            $table->timestamps();
            $table->integer('order')->default(0);
        });

        Schema::create('pdgallerycategory_pdgalleryimage', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->unsignedBigInteger('pdgalleryimage_id')->index('pdgallerycategory_pdgalleryimage_pdgalleryimage_id_foreign');
            $table->unsignedBigInteger('pdgallerycategory_id')->index('pdgallerycategory_pdgalleryimage_pdgallerycategory_id_foreign');
            $table->timestamps();

            $table->unique(['pdgalleryimage_id', 'pdgallerycategory_id'], 'pdgallerycategory_pdgalleryimage_image_category_unique');
        });

        Schema::create('pdgalleryimages', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('path');
            $table->string('filename');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('user_id')->index('pdgalleryimages_user_id_foreign');
            $table->unsignedBigInteger('pdserver_id')->nullable()->index('pdgalleryimages_pdserver_id_foreign');
            $table->unsignedBigInteger('pdlocation_id')->nullable()->index('pdgalleryimages_pdlocation_id_foreign');
            $table->timestamps();
        });

        Schema::create('pdgalleryvotings', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('pdgalleryimage_id')->index('pdgalleryvotings_pdgalleryimage_id_foreign');
            $table->unsignedBigInteger('user_id')->index('pdgalleryvotings_user_id_foreign');
            $table->tinyInteger('vote');
            $table->timestamps();

            $table->unique(['pdgalleryimage_id', 'user_id'], 'pdgalleryvotings_image_user_unique');
        });

        Schema::create('pdlocations', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->timestamps();
            $table->float('lon', 24);
            $table->float('lat', 24);
            $table->unsignedBigInteger('user_id')->index('pdlocations_user_id_foreign');
            $table->unsignedBigInteger('categorie_id')->index('pdlocations_categorie_id_foreign');
            $table->string('description')->nullable();
            $table->unsignedBigInteger('pdserver_id')->nullable()->index('pdlocations_pdserver_id_foreign');
            $table->unsignedBigInteger('map_id')->nullable()->index('pdlocations_map_id_foreign');
        });

        Schema::create('pdservers', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('region');
            $table->string('name');
            $table->timestamps();
            $table->integer('position')->nullable();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();

            $table->unique(['name', 'guard_name']);
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('tokenable_type');
            $table->unsignedBigInteger('tokenable_id');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['tokenable_type', 'tokenable_id']);
        });

        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id')->index('role_has_permissions_role_id_foreign');

            $table->primary(['permission_id', 'role_id']);
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();

            $table->unique(['name', 'guard_name']);
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->collation = 'utf8mb4_unicode_ci';
            $table->charset = 'utf8mb4';

            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->timestamp('lastlogin')->nullable();
            $table->integer('guild_id')->nullable();
            $table->text('guild_list')->nullable();
            $table->string('social_name')->nullable();
            $table->string('social_avatar')->nullable();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->foreign(['categorytype_id'], 'categories_category_type_id_foreign')->references(['id'])->on('categorytypes')->onUpdate('no action')->onDelete('cascade');
        });

        Schema::table('media', function (Blueprint $table) {
            $table->foreign(['original_media_id'])->references(['id'])->on('media')->onUpdate('no action')->onDelete('set null');
        });

        Schema::table('mediables', function (Blueprint $table) {
            $table->foreign(['media_id'])->references(['id'])->on('media')->onUpdate('no action')->onDelete('cascade');
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->foreign(['menu_id'])->references(['id'])->on('menus')->onUpdate('no action')->onDelete('cascade');
        });

        Schema::table('model_has_categories', function (Blueprint $table) {
            $table->foreign(['category_id'])->references(['id'])->on('categories')->onUpdate('no action')->onDelete('cascade');
        });

        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->foreign(['permission_id'])->references(['id'])->on('permissions')->onUpdate('no action')->onDelete('cascade');
        });

        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->foreign(['role_id'])->references(['id'])->on('roles')->onUpdate('no action')->onDelete('cascade');
        });

        Schema::table('pddiscoveredlocations', function (Blueprint $table) {
            $table->foreign(['location_id'])->references(['id'])->on('pdlocations')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('pdgallerycategory_pdgalleryimage', function (Blueprint $table) {
            $table->foreign(['pdgallerycategory_id'])->references(['id'])->on('pdgallerycategories')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['pdgalleryimage_id'])->references(['id'])->on('pdgalleryimages')->onUpdate('no action')->onDelete('cascade');
        });

        Schema::table('pdgalleryimages', function (Blueprint $table) {
            $table->foreign(['pdlocation_id'])->references(['id'])->on('pdlocations')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['pdserver_id'])->references(['id'])->on('pdservers')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('pdgalleryvotings', function (Blueprint $table) {
            $table->foreign(['pdgalleryimage_id'])->references(['id'])->on('pdgalleryimages')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('pdlocations', function (Blueprint $table) {
            $table->foreign(['categorie_id'])->references(['id'])->on('categories')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['map_id'])->references(['id'])->on('maps')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['pdserver_id'])->references(['id'])->on('pdservers')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('role_has_permissions', function (Blueprint $table) {
            $table->foreign(['permission_id'])->references(['id'])->on('permissions')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['role_id'])->references(['id'])->on('roles')->onUpdate('no action')->onDelete('cascade');
        });

        // Default gallery categories
        DB::table('pdgallerycategories')->insert([
            [
                'id' => 1,
                'slug' => 'architecture',
                'name_en' => 'Architecture',
                'name_de' => 'Architektur',
                'name_fr' => 'Architecture',
                'name_es' => 'Arquitectura',
                'name_pl' => 'Architektura',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'slug' => 'clan',
                'name_en' => 'Clan & Community',
                'name_de' => 'Clan & Gemeinschaft',
                'name_fr' => 'Clan et communauté',
                'name_es' => 'Clan y comunidad',
                'name_pl' => 'Klan i społeczność',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'slug' => 'combat',
                'name_en' => 'Combat',
                'name_de' => 'Kampf',
                'name_fr' => 'Combat',
                'name_es' => 'Combate',
                'name_pl' => 'Walka',
                'order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'slug' => 'nature',
                'name_en' => 'Nature & Landscape',
                'name_de' => 'Natur & Landschaft',
                'name_fr' => 'Nature et paysage',
                'name_es' => 'Naturaleza y paisaje',
                'name_pl' => 'Natura i krajobraz',
                'order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 100,
                'slug' => 'gathering',
                'name_en' => 'Gathering',
                'name_de' => 'Sammeln',
                'name_fr' => 'Récolte',
                'name_es' => 'Recolección',
                'name_pl' => 'Zbieractwo',
                'order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 99,
                'slug' => 'other',
                'name_en' => 'Other',
                'name_de' => 'Sonstiges',
                'name_fr' => 'Divers',
                'name_es' => 'Otros',
                'name_pl' => 'Inne',
                'order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rolling back the initial schema drops every table.
        if (Schema::hasTable('users') && DB::table('users')->exists()) {
            throw new RuntimeException('Refusing to roll back the initial schema: the database contains users.');
        }

        Schema::table('role_has_permissions', function (Blueprint $table) {
            $table->dropForeign('role_has_permissions_permission_id_foreign');
            $table->dropForeign('role_has_permissions_role_id_foreign');
        });

        Schema::table('pdlocations', function (Blueprint $table) {
            $table->dropForeign('pdlocations_categorie_id_foreign');
            $table->dropForeign('pdlocations_map_id_foreign');
            $table->dropForeign('pdlocations_pdserver_id_foreign');
            $table->dropForeign('pdlocations_user_id_foreign');
        });

        Schema::table('pdgalleryvotings', function (Blueprint $table) {
            $table->dropForeign('pdgalleryvotings_pdgalleryimage_id_foreign');
            $table->dropForeign('pdgalleryvotings_user_id_foreign');
        });

        Schema::table('pdgalleryimages', function (Blueprint $table) {
            $table->dropForeign('pdgalleryimages_pdlocation_id_foreign');
            $table->dropForeign('pdgalleryimages_pdserver_id_foreign');
            $table->dropForeign('pdgalleryimages_user_id_foreign');
        });

        Schema::table('pdgallerycategory_pdgalleryimage', function (Blueprint $table) {
            $table->dropForeign('pdgallerycategory_pdgalleryimage_pdgallerycategory_id_foreign');
            $table->dropForeign('pdgallerycategory_pdgalleryimage_pdgalleryimage_id_foreign');
        });

        Schema::table('pddiscoveredlocations', function (Blueprint $table) {
            $table->dropForeign('pddiscoveredlocations_location_id_foreign');
            $table->dropForeign('pddiscoveredlocations_user_id_foreign');
        });

        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->dropForeign('model_has_roles_role_id_foreign');
        });

        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->dropForeign('model_has_permissions_permission_id_foreign');
        });

        Schema::table('model_has_categories', function (Blueprint $table) {
            $table->dropForeign('model_has_categories_category_id_foreign');
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropForeign('menu_items_menu_id_foreign');
        });

        Schema::table('mediables', function (Blueprint $table) {
            $table->dropForeign('mediables_media_id_foreign');
        });

        Schema::table('media', function (Blueprint $table) {
            $table->dropForeign('media_original_media_id_foreign');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign('categories_category_type_id_foreign');
        });

        Schema::dropIfExists('users');

        Schema::dropIfExists('sessions');

        Schema::dropIfExists('roles');

        Schema::dropIfExists('role_has_permissions');

        Schema::dropIfExists('personal_access_tokens');

        Schema::dropIfExists('permissions');

        Schema::dropIfExists('pdservers');

        Schema::dropIfExists('pdlocations');

        Schema::dropIfExists('pdgalleryvotings');

        Schema::dropIfExists('pdgalleryimages');

        Schema::dropIfExists('pdgallerycategory_pdgalleryimage');

        Schema::dropIfExists('pdgallerycategories');

        Schema::dropIfExists('pddiscoveredlocations');

        Schema::dropIfExists('password_reset_tokens');

        Schema::dropIfExists('model_has_roles');

        Schema::dropIfExists('model_has_permissions');

        Schema::dropIfExists('model_has_categories');

        Schema::dropIfExists('menus');

        Schema::dropIfExists('menu_items');

        Schema::dropIfExists('mediables');

        Schema::dropIfExists('media');

        Schema::dropIfExists('maps');

        Schema::dropIfExists('jobs');

        Schema::dropIfExists('job_batches');

        Schema::dropIfExists('failed_jobs');

        Schema::dropIfExists('categorytypes');

        Schema::dropIfExists('categories');

        Schema::dropIfExists('cache_locks');

        Schema::dropIfExists('cache');
    }
};
