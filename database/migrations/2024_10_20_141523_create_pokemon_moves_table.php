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
        Schema::create('pokemon_moves', function (Blueprint $table) {
            $table->string('originality_id', 30);
            $table->unsignedInteger('move_no');
            $table->unsignedInteger('move_id');

            $table->foreign('originality_id')->references('originality_id')->on('owned_pokemon')->onDelete('cascade');
            $table->foreign('move_id')->references('move_id')->on('possible_moves')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemon_moves');
    }
};
