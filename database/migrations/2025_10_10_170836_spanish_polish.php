<?php

// run by name php artisan
// php artisan migrate --path=/database/migrations/2025_10_10_170836_spanish_polish.php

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
        Schema::table('categories', function($table) {
            $table->string('name_es')->nullable()->after('name_fr');
            $table->string('name_pl')->nullable()->after('name_es');
        });

        Schema::table('categorytypes', function($table) {
            $table->string('name_es')->nullable()->after('name_fr');
            $table->string('name_pl')->nullable()->after('name_es');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('categorytypes', function ($table) {
            $table->dropColumn('name_es');
            $table->dropColumn('name_pl');
        });

        Schema::table('categories', function ($table) {
            $table->dropColumn('name_es');
            $table->dropColumn('name_pl');
        });
    }
};
