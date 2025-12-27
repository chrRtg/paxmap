<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pdgalleryimages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('path');
            $table->string('filename');
            // Optional description, validated to max 4000 chars at application level
            $table->text('description')->nullable();
            $table->unsignedBigInteger('user_id')->index('pdgalleryimages_user_id_foreign');
            $table->unsignedBigInteger('pdserver_id')->nullable()->index('pdgalleryimages_pdserver_id_foreign');
            $table->unsignedBigInteger('pdlocation_id')->nullable()->index('pdgalleryimages_pdlocation_id_foreign');
            $table->timestamps();
        });

        // Categories for gallery images
        Schema::create('pdgallerycategories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug')->unique();
            $table->string('name_en')->nullable();
            $table->string('name_de')->nullable();
            $table->string('name_fr')->nullable();
            $table->string('name_es')->nullable();
            $table->string('name_pl')->nullable();
            $table->timestamps();
        });

        // Seed initial categories (id, slug)
        DB::table('pdgallerycategories')->insert([
            [
                'id' => 1,
                'slug' => 'architecture',
                'name_en' => 'Architecture',
                'name_de' => 'Architektur',
                'name_fr' => 'Architecture',
                'name_es' => 'Arquitectura',
                'name_pl' => 'Architektura',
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
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Pivot table for many-to-many relation between images and categories
        Schema::create('pdgallerycategory_pdgalleryimage', function (Blueprint $table) {
            $table->unsignedBigInteger('pdgalleryimage_id')->index('pdgallerycategory_pdgalleryimage_pdgalleryimage_id_foreign');
            $table->unsignedBigInteger('pdgallerycategory_id')->index('pdgallerycategory_pdgalleryimage_pdgallerycategory_id_foreign');
            $table->timestamps();

            $table->unique(['pdgalleryimage_id', 'pdgallerycategory_id'], 'pdgallerycategory_pdgalleryimage_image_category_unique');
        });

        Schema::create('pdgalleryvotings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('pdgalleryimage_id')->index('pdgalleryvotings_pdgalleryimage_id_foreign');
            $table->unsignedBigInteger('user_id')->index('pdgalleryvotings_user_id_foreign');
            $table->unsignedTinyInteger('vote');
            $table->timestamps();

            $table->unique(['pdgalleryimage_id', 'user_id'], 'pdgalleryvotings_image_user_unique');
        });

        Schema::table('pdgalleryimages', function (Blueprint $table) {
            $table->foreign(['pdlocation_id'])->references(['id'])->on('pdlocations')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['pdserver_id'])->references(['id'])->on('pdservers')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('pdgallerycategory_pdgalleryimage', function (Blueprint $table) {
            $table->foreign(['pdgalleryimage_id'])->references(['id'])->on('pdgalleryimages')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['pdgallerycategory_id'])->references(['id'])->on('pdgallerycategories')->onUpdate('no action')->onDelete('cascade');
        });

        Schema::table('pdgalleryvotings', function (Blueprint $table) {
            $table->foreign(['pdgalleryimage_id'])->references(['id'])->on('pdgalleryimages')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pdgallerycategory_pdgalleryimage', function (Blueprint $table) {
            $table->dropForeign('pdgallerycategory_pdgalleryimage_pdgalleryimage_id_foreign');
            $table->dropForeign('pdgallerycategory_pdgalleryimage_pdgallerycategory_id_foreign');
            $table->dropUnique('pdgallerycategory_pdgalleryimage_image_category_unique');
        });

        Schema::table('pdgalleryvotings', function (Blueprint $table) {
            $table->dropForeign('pdgalleryvotings_pdgalleryimage_id_foreign');
            $table->dropForeign('pdgalleryvotings_user_id_foreign');
            $table->dropUnique('pdgalleryvotings_image_user_unique');
        });

        Schema::table('pdgalleryimages', function (Blueprint $table) {
            $table->dropForeign('pdgalleryimages_pdlocation_id_foreign');
            $table->dropForeign('pdgalleryimages_pdserver_id_foreign');
            $table->dropForeign('pdgalleryimages_user_id_foreign');
        });

        Schema::dropIfExists('pdgallerycategory_pdgalleryimage');
        Schema::dropIfExists('pdgallerycategories');
        Schema::dropIfExists('pdgalleryvotings');
        Schema::dropIfExists('pdgalleryimages');
    }
};
