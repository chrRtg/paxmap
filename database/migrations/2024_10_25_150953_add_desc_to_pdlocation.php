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
        Schema::table('pdlocations', function (Blueprint $table) {
            $table->string('description', length: 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pdlocations', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
