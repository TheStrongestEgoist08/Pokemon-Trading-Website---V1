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
        Schema::create('owned_pokemon', function (Blueprint $table) {
            $table->string('originality_id', 30)->primary();
            $table->unsignedInteger('pokemon_id');
            $table->unsignedInteger('level');
            $table->integer('owner_id');

            $table->foreign('pokemon_id')->references('pokemon_id')->on('pokemon')->onDelete('cascade');
            $table->foreign('owner_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owned_pokemon');
    }
};
