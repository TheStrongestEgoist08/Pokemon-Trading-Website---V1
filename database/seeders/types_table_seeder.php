<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class types_table_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ["type_id"=> 1, "type" => "Normal"],
            ["type_id"=> 2, "type" => "Fire"],
            ["type_id"=> 3, "type" => "Water"],
            ["type_id"=> 4, "type" => "Electric"],
            ["type_id"=> 5, "type" => "Grass"],
            ["type_id"=> 6, "type" => "Ice"],
            ["type_id"=> 7, "type" => "Fighting"],
            ["type_id"=> 8, "type" => "Poison"],
            ["type_id"=> 9, "type" => "Ground"],
            ["type_id"=> 10, "type" => "Flying"],
            ["type_id"=> 11, "type" => "Psychic"],
            ["type_id"=> 12, "type" => "Bug"],
            ["type_id"=> 13, "type" => "Rock"],
            ["type_id"=> 14, "type" => "Ghost"],
            ["type_id"=> 15, "type" => "Dragon"],
            ["type_id"=> 16, "type" => "Dark"],
            ["type_id"=> 17, "type" => "Steel"],
            ["type_id"=> 18, "type" => "Fairy"],
        ];

        DB::table('types')->insert($types);
    }
}
