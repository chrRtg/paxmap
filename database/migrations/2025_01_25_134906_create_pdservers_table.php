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
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        Schema::create('pdservers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('region');
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('category_types', function (Blueprint $table) {
            $table->boolean('mapspecific')->default(0);
        });

        Schema::table('pdlocations', function (Blueprint $table) {
            $table->unsignedBigInteger('pdserver_id')->default(0); 
            $table->foreign('pdserver_id')
                ->references('id')
                ->on('pdservers')
                ->onDelete('cascade');      
        });

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdservers');

        Schema::table('category_types', function (Blueprint $table) {
            $table->dropColumn('mapspecific');
        });        
    }
};
