<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            pokedex_table_seeder::class,
        ]);

        $this->call([
            types_table_seeder::class,
        ]);

        $this->call([
            pokemon_table_seeder::class,
        ]);

        $this->call([
            user_table_seeder::class,
        ]);

        $this->call([
            possible_abilities_seeder::class,
        ]);

        $this->call([
            possible_moves_seeder::class,
        ]);

        /*
        $this->call([
            owned_pokemon_seeder::class,
        ]);
        */

        /*
        $this->call([
            pokemon_moves_seeder::class,
        ]);
        */

        /*
        $this->call([
            pokemon_abilities_seeder::class,
        ]);
        */
    }
}
