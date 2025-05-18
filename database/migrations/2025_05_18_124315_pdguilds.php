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
        Schema::create('pdguilds', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('users', function($table) {
            $table->integer('guild_id');
            $table->text('guild_list');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdguilds');

        Schema::table('users', function($table) {
            $table->dropColumn('guild_id');
            $table->dropColumn('guild_list');
        });
    }
};
