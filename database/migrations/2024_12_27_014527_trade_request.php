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
        Schema::create('trade_request', function(Blueprint $table) {
            $table->unsignedBigInteger('trade_id')->primary()->autoIncrement();
            $table->integer('owner_id');
            $table->string('owned_pokemon_id', 30);
            $table->unsignedInteger('requested_pokemon_id');
            $table->unsignedInteger('level_requirement');
            $table->enum('status', ['PENDING', 'ONGOING', 'DONE'])->default('pending');
            $table->text('description');
            $table->timestamps();

            $table->foreign('owner_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('owned_pokemon_id')->references('originality_id')->on('owned_pokemon')->onDelete('cascade');
            $table->foreign('requested_pokemon_id')->references('pokemon_id')->on('pokemon')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trade_request');
    }
};
