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
        Schema::create('trade_notification', function(Blueprint $table) {
            $table->unsignedBigInteger('notification_id')->primary()->autoIncrement();
            $table->unsignedBigInteger('trade_id');
            $table->integer('owner_id');
            $table->string('pokemon_to_be_traded_id', 30);
            $table->integer('traider_id');
            $table->string('traders_pokemon_id', 30);
            $table->text('description');
            $table->enum('transaction_status', ['PENDING', 'REJECTED', 'ACCEPTED']);
            $table->boolean('read')->default(0);
            $table->date('date');
            $table->time('time');

            $table->foreign('trade_id')->references('trade_id')->on('trade_request')->onDelete('cascade');
            $table->foreign('owner_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('pokemon_to_be_traded_id')->references('originality_id')->on('owned_pokemon')->onDelete('cascade');
            $table->foreign('traider_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('traders_pokemon_id')->references('originality_id')->on('owned_pokemon')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trade_notification');
    }
};
