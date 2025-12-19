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
        Schema::create('owner_history', function (Blueprint $table) {
            $table->string('originality_id', 30);
            $table->unsignedInteger('owner_no');
            $table->integer('owner_id');
            $table->dateTime('date_owned');

            $table->foreign('originality_id')->references('originality_id')->on('owned_pokemon')->onDelete('cascade');
            $table->foreign('owner_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owner_history');
    }
};
