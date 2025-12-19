<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
class possible_abilities_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $possibleAbilities = [
            // Normal Type
            ['type_id' => 1, 'ability' => 'Run Away'],
            ['type_id' => 1, 'ability' => 'Adaptability'],
            ['type_id' => 1, 'ability' => 'Keen Eye'],
            ['type_id' => 1, 'ability' => 'Pickup'],
            ['type_id' => 1, 'ability' => 'Guts'],
            ['type_id' => 1, 'ability' => 'Early Bird'],

            // Fire Type
            ['type_id' => 2, 'ability' => 'Blaze'],
            ['type_id' => 2, 'ability' => 'Flash Fire'],
            ['type_id' => 2, 'ability' => 'Flame Body'],
            ['type_id' => 2, 'ability' => 'Magma Armor'],
            ['type_id' => 2, 'ability' => 'White Smoke'],
            ['type_id' => 2, 'ability' => 'Drought'],

            // Water Type
            ['type_id' => 3, 'ability' => 'Torrent'],
            ['type_id' => 3, 'ability' => 'Rain Dish'],
            ['type_id' => 3, 'ability' => 'Water Absorb'],
            ['type_id' => 3, 'ability' => 'Swift Swim'],
            ['type_id' => 3, 'ability' => 'Hydration'],
            ['type_id' => 3, 'ability' => 'Shell Armor'],

            // Electric Type
            ['type_id' => 4, 'ability' => 'Static'],
            ['type_id' => 4, 'ability' => 'Lightning Rod'],
            ['type_id' => 4, 'ability' => 'Volt Absorb'],
            ['type_id' => 4, 'ability' => 'Motor Drive'],
            ['type_id' => 4, 'ability' => 'Plus'],
            ['type_id' => 4, 'ability' => 'Minus'],

            // Grass Type
            ['type_id' => 5, 'ability' => 'Overgrow'],
            ['type_id' => 5, 'ability' => 'Chlorophyll'],
            ['type_id' => 5, 'ability' => 'Leaf Guard'],
            ['type_id' => 5, 'ability' => 'Effect Spore'],
            ['type_id' => 5, 'ability' => 'Harvest'],
            ['type_id' => 5, 'ability' => 'Flower Veil'],

            // Ice Type
            ['type_id' => 6, 'ability' => 'Ice Body'],
            ['type_id' => 6, 'ability' => 'Snow Cloak'],
            ['type_id' => 6, 'ability' => 'Refrigerate'],
            ['type_id' => 6, 'ability' => 'Slush Rush'],
            ['type_id' => 6, 'ability' => 'Ice Scales'],
            ['type_id' => 6, 'ability' => 'Thick Fat'],

            // Fighting Type
            ['type_id' => 7, 'ability' => 'Guts'],
            ['type_id' => 7, 'ability' => 'Inner Focus'],
            ['type_id' => 7, 'ability' => 'Iron Fist'],
            ['type_id' => 7, 'ability' => 'No Guard'],
            ['type_id' => 7, 'ability' => 'Steadfast'],
            ['type_id' => 7, 'ability' => 'Defiant'],

            // Poison Type
            ['type_id' => 8, 'ability' => 'Poison Point'],
            ['type_id' => 8, 'ability' => 'Corrosion'],
            ['type_id' => 8, 'ability' => 'Poison Touch'],
            ['type_id' => 8, 'ability' => 'Stench'],
            ['type_id' => 8, 'ability' => 'Liquid Ooze'],
            ['type_id' => 8, 'ability' => 'Regenerator'],

            // Ground Type
            ['type_id' => 9, 'ability' => 'Sand Force'],
            ['type_id' => 9, 'ability' => 'Arena Trap'],
            ['type_id' => 9, 'ability' => 'Sand Veil'],
            ['type_id' => 9, 'ability' => 'Sand Rush'],
            ['type_id' => 9, 'ability' => 'Stamina'],
            ['type_id' => 9, 'ability' => 'Mold Breaker'],

            // Flying Type
            ['type_id' => 10, 'ability' => 'Keen Eye'],
            ['type_id' => 10, 'ability' => 'Aerilate'],
            ['type_id' => 10, 'ability' => 'Gale Wings'],
            ['type_id' => 10, 'ability' => 'Big Pecks'],
            ['type_id' => 10, 'ability' => 'Delta Stream'],
            ['type_id' => 10, 'ability' => 'Defog'],

            // Psychic Type
            ['type_id' => 11, 'ability' => 'Synchronize'],
            ['type_id' => 11, 'ability' => 'Telepathy'],
            ['type_id' => 11, 'ability' => 'Magic Guard'],
            ['type_id' => 11, 'ability' => 'Levitate'],
            ['type_id' => 11, 'ability' => 'Psychic Surge'],
            ['type_id' => 11, 'ability' => 'Forewarn'],

            // Bug Type
            ['type_id' => 12, 'ability' => 'Compound Eyes'],
            ['type_id' => 12, 'ability' => 'Swarm'],
            ['type_id' => 12, 'ability' => 'Tinted Lens'],
            ['type_id' => 12, 'ability' => 'Shield Dust'],
            ['type_id' => 12, 'ability' => 'Rivalry'],
            ['type_id' => 12, 'ability' => 'Overcoat'],

            // Rock Type
            ['type_id' => 13, 'ability' => 'Sturdy'],
            ['type_id' => 13, 'ability' => 'Rock Head'],
            ['type_id' => 13, 'ability' => 'Solid Rock'],
            ['type_id' => 13, 'ability' => 'Sand Stream'],
            ['type_id' => 13, 'ability' => 'Weak Armor'],
            ['type_id' => 13, 'ability' => 'Battle Armor'],

            // Ghost Type
            ['type_id' => 14, 'ability' => 'Levitate'],
            ['type_id' => 14, 'ability' => 'Cursed Body'],
            ['type_id' => 14, 'ability' => 'Infiltrator'],
            ['type_id' => 14, 'ability' => 'Shadow Tag'],
            ['type_id' => 14, 'ability' => 'Wonder Guard'],
            ['type_id' => 14, 'ability' => 'Frisk'],

            // Dragon Type
            ['type_id' => 15, 'ability' => 'Inner Focus'],
            ['type_id' => 15, 'ability' => 'Multiscale'],
            ['type_id' => 15, 'ability' => 'Mold Breaker'],
            ['type_id' => 15, 'ability' => 'Marvel Scale'],
            ['type_id' => 15, 'ability' => 'Tough Claws'],
            ['type_id' => 15, 'ability' => 'Dragon\'s Maw'],

            // Dark Type
            ['type_id' => 16, 'ability' => 'Pressure'],
            ['type_id' => 16, 'ability' => 'Justified'],
            ['type_id' => 16, 'ability' => 'Dark Aura'],
            ['type_id' => 16, 'ability' => 'Strong Jaw'],
            ['type_id' => 16, 'ability' => 'Intimidate'],
            ['type_id' => 16, 'ability' => 'Stakeout'],

            // Steel Type
            ['type_id' => 17, 'ability' => 'Iron Barbs'],
            ['type_id' => 17, 'ability' => 'Heavy Metal'],
            ['type_id' => 17, 'ability' => 'Sturdy'],
            ['type_id' => 17, 'ability' => 'Bulletproof'],
            ['type_id' => 17, 'ability' => 'Clear Body'],
            ['type_id' => 17, 'ability' => 'Light Metal'],

            // Fairy Type
            ['type_id' => 18, 'ability' => 'Cute Charm'],
            ['type_id' => 18, 'ability' => 'Pixilate'],
            ['type_id' => 18, 'ability' => 'Fairy Aura'],
            ['type_id' => 18, 'ability' => 'Aroma Veil'],
            ['type_id' => 18, 'ability' => 'Flower Veil'],
            ['type_id' => 18, 'ability' => 'Magic Guard'],
        ];

        DB::table('possible_abilities')->insert($possibleAbilities);
    }
}
