<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class pokedex_table_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pokedex = [
            ["generation_id"=> 1, "generation" => "Generation 1"],
            ["generation_id"=> 2, "generation" => "Generation 2"],
            ["generation_id"=> 3, "generation" => "Generation 3"],
            ["generation_id"=> 4, "generation" => "Generation 4"],
            ["generation_id"=> 5, "generation" => "Generation 5"],
            ["generation_id"=> 6, "generation" => "Generation 6"],
            ["generation_id"=> 7, "generation" => "Generation 7"],
            ["generation_id"=> 8, "generation" => "Generation 8"],
            ["generation_id"=> 9, "generation" => "Generation 9"],
        ];

        DB::table('pokedex')->insert($pokedex);
    }
}
