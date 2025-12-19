<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class user_table_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            [
                "first_name" => "Carl Michael",
                "last_name"=> "Bigal",
                "age" => 20,
                "email" => "bigalcarlmichael2003@gmail.com",
                "username" => "TheStrongestTrainer",
                "password" => Hash::make("Animelover@120803"),
                "avatar" => null,
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "first_name" => "Kelvin Benedict",
                "last_name"=> "Bigal",
                "age" => 20,
                "email" => "kelvinbigal756@gmail.com",
                "username" => "TheMonster20",
                "password" => Hash::make("1234567890"),
                "avatar" => null,
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "first_name" => "Kenneth",
                "last_name"=> "Bigal",
                "age" => 24,
                "email" => "bigalkenneth@gmail.com",
                "username" => "ThePredator10",
                "password" => Hash::make("1234567890"),
                "avatar" => null,
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "first_name" => "Carl Malone",
                "last_name"=> "Bigal",
                "age" => 18,
                "email" => "carlmalone02@gmail.com",
                "username" => "IhaveNoIdea02",
                "password" => Hash::make("1234567890"),
                "avatar" => null,
                "created_at" => now(),
                "updated_at" => now(),
            ],
        ];

        DB::table('users')->insert($user);
    }
}
