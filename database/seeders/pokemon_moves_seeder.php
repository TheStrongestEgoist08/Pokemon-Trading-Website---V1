<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class pokemon_moves_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pokemonMoves = [
            ['originality_id' => "PKM0001", 'move_no' => 1, 'move_id' => 1],
            ['originality_id' => "PKM0001", 'move_no' => 2, 'move_id' => 2],
            ['originality_id' => "PKM0001", 'move_no' => 3, 'move_id' => 3],
            ['originality_id' => "PKM0001", 'move_no' => 4, 'move_id' => 4],

            ['originality_id' => "PKM0002", 'move_no' => 1, 'move_id' => 5],
            ['originality_id' => "PKM0002", 'move_no' => 2, 'move_id' => 6],
            ['originality_id' => "PKM0002", 'move_no' => 3, 'move_id' => 7],
            ['originality_id' => "PKM0002", 'move_no' => 4, 'move_id' => 8],

            ['originality_id' => "PKM0003", 'move_no' => 1, 'move_id' => 9],
            ['originality_id' => "PKM0003", 'move_no' => 2, 'move_id' => 10],
            ['originality_id' => "PKM0003", 'move_no' => 3, 'move_id' => 11],
            ['originality_id' => "PKM0003", 'move_no' => 4, 'move_id' => 12],

            ['originality_id' => "PKM0004", 'move_no' => 1, 'move_id' => 13],
            ['originality_id' => "PKM0004", 'move_no' => 2, 'move_id' => 14],
            ['originality_id' => "PKM0004", 'move_no' => 3, 'move_id' => 15],
            ['originality_id' => "PKM0004", 'move_no' => 4, 'move_id' => 16],

            ['originality_id' => "PKM0005", 'move_no' => 1, 'move_id' => 17],
            ['originality_id' => "PKM0005", 'move_no' => 2, 'move_id' => 18],
            ['originality_id' => "PKM0005", 'move_no' => 3, 'move_id' => 19],
            ['originality_id' => "PKM0005", 'move_no' => 4, 'move_id' => 20],

        ];

        DB::table('pokemon_moves')->insert($pokemonMoves);
    }
}
