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
        Schema::create('trade_history', function (Blueprint $table) {
            $table->unsignedBigInteger('trade_no')->primary()->autoIncrement();
            $table->unsignedBigInteger('trade_id');
            $table->integer('trainer_id');
            $table->string('pokemon_to_be_trade_id', 30);
            $table->string('exchange_pokemon_id', 30);
            $table->integer('trader_id');
            $table->dateTime('date_traded');

            $table->foreign('pokemon_to_be_trade_id')->references('originality_id')->on('owned_pokemon')->onDelete('cascade');
            $table->foreign('trainer_id')->references('user_id')->on('users')->onDelete('cascade');

            $table->foreign('exchange_pokemon_id')->references('originality_id')->on('owned_pokemon')->onDelete('cascade');
            $table->foreign('trader_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trade_history');
    }
};
