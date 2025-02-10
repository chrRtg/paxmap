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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_de', length: 255)->nullable();
            $table->string('name_fr', length: 255)->nullable();
        });

        Schema::table('category_types', function (Blueprint $table) {
            $table->string('name_de', length: 255)->nullable();
            $table->string('name_fr', length: 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('name_de');
            $table->dropColumn('name_fr');
        });

        Schema::table('category_types', function (Blueprint $table) {
            $table->dropColumn('name_de');
            $table->dropColumn('name_fr');
        });
    }
};
