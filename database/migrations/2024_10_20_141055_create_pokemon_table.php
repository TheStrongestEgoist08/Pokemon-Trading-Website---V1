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
        Schema::create('pokemon', function (Blueprint $table) {
            $table->unsignedInteger('pokemon_id')->primary()->autoIncrement();
            $table->unsignedInteger('generation_id');
            $table->string('pokemon_name');
            $table->unsignedInteger('type_1');
            $table->unsignedInteger('type_2')->nullable();
            $table->decimal('height', 5, 2);
            $table->decimal('weight', 6, 2);
            $table->string('evolution_requirement')->nullable();
            $table->integer('hp');
            $table->integer('attack');
            $table->integer('defense');
            $table->integer('speed');
            $table->integer('special_attack');
            $table->integer('special_defense');
            $table->integer('evolution_line');
            $table->text('description');
            $table->string('image');

            $table->foreign('type_1')->references('type_id')->on('types')->onDelete('cascade');
            $table->foreign('type_2')->references('type_id')->on('types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemon');
    }
};
