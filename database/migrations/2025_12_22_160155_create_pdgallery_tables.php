<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            $table->unsignedBigInteger('user_id')->index('pdgalleryimages_user_id_foreign');
            $table->unsignedBigInteger('pdserver_id')->nullable()->index('pdgalleryimages_pdserver_id_foreign');
            $table->unsignedBigInteger('pdlocation_id')->nullable()->index('pdgalleryimages_pdlocation_id_foreign');
            $table->timestamps();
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

        Schema::dropIfExists('pdgalleryvotings');
        Schema::dropIfExists('pdgalleryimages');
    }
};
