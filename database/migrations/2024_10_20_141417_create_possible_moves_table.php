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
        Schema::create('possible_moves', function (Blueprint $table) {
            $table->unsignedInteger('move_id')->primary()->autoIncrement();
            $table->unsignedInteger('type_id');
            $table->string('move', 100)->unique();

            $table->foreign('type_id')->references('type_id')->on('types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('possible_moves');
    }
};
