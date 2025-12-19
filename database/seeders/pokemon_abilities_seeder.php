<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class pokemon_abilities_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pokemonAbilities = [
            ['originality_id' => "PKM0001", 'ability_no' => 1, 'ability_id' => 1],
            ['originality_id' => "PKM0001", 'ability_no' => 2, 'ability_id' => 2],
            ['originality_id' => "PKM0001", 'ability_no' => 3, 'ability_id' => 3],
            ['originality_id' => "PKM0001", 'ability_no' => 4, 'ability_id' => 4],

            ['originality_id' => "PKM0002", 'ability_no' => 1, 'ability_id' => 5],
            ['originality_id' => "PKM0002", 'ability_no' => 2, 'ability_id' => 6],
            ['originality_id' => "PKM0002", 'ability_no' => 3, 'ability_id' => 7],
            ['originality_id' => "PKM0002", 'ability_no' => 4, 'ability_id' => 8],

            ['originality_id' => "PKM0003", 'ability_no' => 1, 'ability_id' => 9],
            ['originality_id' => "PKM0003", 'ability_no' => 2, 'ability_id' => 10],
            ['originality_id' => "PKM0003", 'ability_no' => 3, 'ability_id' => 11],
            ['originality_id' => "PKM0003", 'ability_no' => 4, 'ability_id' => 12],

            ['originality_id' => "PKM0004", 'ability_no' => 1, 'ability_id' => 13],
            ['originality_id' => "PKM0004", 'ability_no' => 2, 'ability_id' => 14],
            ['originality_id' => "PKM0004", 'ability_no' => 3, 'ability_id' => 15],
            ['originality_id' => "PKM0004", 'ability_no' => 4, 'ability_id' => 16],

            ['originality_id' => "PKM0005", 'ability_no' => 1, 'ability_id' => 17],
            ['originality_id' => "PKM0005", 'ability_no' => 2, 'ability_id' => 18],
            ['originality_id' => "PKM0005", 'ability_no' => 3, 'ability_id' => 19],
            ['originality_id' => "PKM0005", 'ability_no' => 4, 'ability_id' => 20],

        ];

        DB::table('pokemon_abilities')->insert($pokemonAbilities);
    }
}
