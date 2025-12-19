<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class owned_pokemon_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owned_pokemon = [
            ['originality_id' => "PKM0001", 'level'=> 50, 'pokemon_id' => 3, 'owner_id' => 1],
            ['originality_id' => "PKM0002", 'level'=> 50, 'pokemon_id' => 150, 'owner_id' => 1],
            ['originality_id' => "PKM0003", 'level'=> 50, 'pokemon_id' => 157, 'owner_id' => 1],
            ['originality_id' => "PKM0004", 'level'=> 50, 'pokemon_id' => 224, 'owner_id' => 1],
            ['originality_id' => "PKM0005", 'level'=> 50, 'pokemon_id' => 234, 'owner_id' => 1],
        ];

        DB::table('owned_pokemon')->insert($owned_pokemon);
    }
}
