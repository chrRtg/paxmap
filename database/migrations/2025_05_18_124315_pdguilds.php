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
        Schema::create('pddiscoveredlocations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('location_id')->index('pddiscoveredlocations_pdlocation_id_foreign');
            $table->unsignedBigInteger('user_id')->index('pddiscoveredlocations_user_id_foreign');
            $table->unsignedBigInteger('clan_id')->nullable();
            $table->timestamps();
        });


        Schema::table('pddiscoveredlocations', function (Blueprint $table) {
            $table->foreign(['location_id'])->references(['id'])->on('pdlocations')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('users', function($table) {
            $table->integer('guild_id')->nullable();
            $table->text('guild_list')->nullable();
        });

        Schema::table('categories', function($table) {
            $table->boolean('public')->default(false)->after('enabled')->index();
            $table->index('enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pddiscoveredlocations', function (Blueprint $table) {
            $table->dropForeign('pddiscoveredlocations_pdlocation_id_foreign');
            $table->dropForeign('pddiscoveredlocations_user_id_foreign');
        });

        Schema::dropIfExists('pddiscoveredlocations');

        Schema::table('users', function ($table) {
            $table->dropColumn('guild_id');
            $table->dropColumn('guild_list');
        });
    }
};
