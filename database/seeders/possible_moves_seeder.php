<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class possible_moves_seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $moves = [
            // Normal type moves (type_id = 1)
            ['type_id' => 1, 'move' => 'Pound'],
            ['type_id' => 1, 'move' => 'Double Slap'],
            ['type_id' => 1, 'move' => 'Comet Punch'],
            ['type_id' => 1, 'move' => 'Mega Punch'],
            ['type_id' => 1, 'move' => 'Pay Day'],
            ['type_id' => 1, 'move' => 'Scratch'],
            ['type_id' => 1, 'move' => 'Vice Grip'],
            ['type_id' => 1, 'move' => 'Guillotine'],
            ['type_id' => 1, 'move' => 'Razor Wind'],
            ['type_id' => 1, 'move' => 'Swords Dance'],
            ['type_id' => 1, 'move' => 'Cut'],
            ['type_id' => 1, 'move' => 'Gust'],
            ['type_id' => 1, 'move' => 'Wing Attack'],
            ['type_id' => 1, 'move' => 'Whirlwind'],
            ['type_id' => 1, 'move' => 'Bind'],
            ['type_id' => 1, 'move' => 'Slam'],
            ['type_id' => 1, 'move' => 'Stomp'],
            ['type_id' => 1, 'move' => 'Rolling Kick'],
            ['type_id' => 1, 'move' => 'Headbutt'],
            ['type_id' => 1, 'move' => 'Horn Attack'],
            ['type_id' => 1, 'move' => 'Fury Attack'],
            ['type_id' => 1, 'move' => 'Horn Drill'],
            ['type_id' => 1, 'move' => 'Tackle'],
            ['type_id' => 1, 'move' => 'Body Slam'],
            ['type_id' => 1, 'move' => 'Wrap'],
            ['type_id' => 1, 'move' => 'Take Down'],
            ['type_id' => 1, 'move' => 'Thrash'],
            ['type_id' => 1, 'move' => 'Double-Edge'],
            ['type_id' => 1, 'move' => 'Hyper Beam'],
            ['type_id' => 1, 'move' => 'Rage'],
            ['type_id' => 1, 'move' => 'Bide'],
            ['type_id' => 1, 'move' => 'Metronome'],
            ['type_id' => 1, 'move' => 'Self-Destruct'],
            ['type_id' => 1, 'move' => 'Egg Bomb'],
            ['type_id' => 1, 'move' => 'Swift'],
            ['type_id' => 1, 'move' => 'Skull Bash'],
            ['type_id' => 1, 'move' => 'Spike Cannon'],

            // Fire type moves (type_id = 2)
            ['type_id' => 2, 'move' => 'Ember'],
            ['type_id' => 2, 'move' => 'Flamethrower'],
            ['type_id' => 2, 'move' => 'Fire Spin'],
            ['type_id' => 2, 'move' => 'Fire Blast'],
            ['type_id' => 2, 'move' => 'Will-O-Wisp'],
            ['type_id' => 2, 'move' => 'Lava Plume'],
            ['type_id' => 2, 'move' => 'Heat Wave'],
            ['type_id' => 2, 'move' => 'Flare Blitz'],

            // Water type moves (type_id = 3)
            ['type_id' => 3, 'move' => 'Water Gun'],
            ['type_id' => 3, 'move' => 'Hydro Pump'],
            ['type_id' => 3, 'move' => 'Surf'],
            ['type_id' => 3, 'move' => 'Bubble Beam'],
            ['type_id' => 3, 'move' => 'Withdraw'],
            ['type_id' => 3, 'move' => 'Clamp'],
            ['type_id' => 3, 'move' => 'Crabhammer'],
            ['type_id' => 3, 'move' => 'Dive'],
            ['type_id' => 3, 'move' => 'Whirlpool'],
            ['type_id' => 3, 'move' => 'Waterfall'],
            ['type_id' => 3, 'move' => 'Wave Crash'],
            ['type_id' => 3, 'move' => 'Chilling Water'],
            ['type_id' => 3, 'move' => 'Bubble'],

            // Electric type moves (type_id = 4)
            ['type_id' => 4, 'move' => 'Thunder Shock'],
            ['type_id' => 4, 'move' => 'Thunderbolt'],
            ['type_id' => 4, 'move' => 'Thunder'],
            ['type_id' => 4, 'move' => 'Thunder Wave'],
            ['type_id' => 4, 'move' => 'Charge'],
            ['type_id' => 4, 'move' => 'Charge Beam'],
            ['type_id' => 4, 'move' => 'Double Shock'],
            ['type_id' => 4, 'move' => 'Electrify'],
            ['type_id' => 4, 'move' => 'Electro Ball'],
            ['type_id' => 4, 'move' => 'Electro Drift'],
            ['type_id' => 4, 'move' => 'Electro Shot'],
            ['type_id' => 4, 'move' => 'Thunder Cage'],
            ['type_id' => 4, 'move' => 'Thunderclap'],

            // Grass type moves (type_id = 5)
            ['type_id' => 5, 'move' => 'Vine Whip'],
            ['type_id' => 5, 'move' => 'Razor Leaf'],
            ['type_id' => 5, 'move' => 'Solar Beam'],
            ['type_id' => 5, 'move' => 'Petal Dance'],
            ['type_id' => 5, 'move' => 'Leaf Storm'],
            ['type_id' => 5, 'move' => 'Grass Knot'],
            ['type_id' => 5, 'move' => 'Energy Ball'],

            // Ice type moves (type_id = 6)
            ['type_id' => 6, 'move' => 'Ice Beam'],
            ['type_id' => 6, 'move' => 'Blizzard'],
            ['type_id' => 6, 'move' => 'Aurora Beam'],
            ['type_id' => 6, 'move' => 'Aurora Veil'],
            ['type_id' => 6, 'move' => 'Avalanche'],
            ['type_id' => 6, 'move' => 'Ice Burn'],
            ['type_id' => 6, 'move' => 'Ice Fang'],
            ['type_id' => 6, 'move' => 'Ice Hammer'],
            ['type_id' => 6, 'move' => 'Ice Punch'],
            ['type_id' => 6, 'move' => 'Ice Shard'],

            // Fighting type moves (type_id = 7)
            ['type_id' => 7, 'move' => 'Karate Chop'],
            ['type_id' => 7, 'move' => 'Low Kick'],
            ['type_id' => 7, 'move' => 'Seismic Toss'],
            ['type_id' => 7, 'move' => 'Submission'],
            ['type_id' => 7, 'move' => 'Counter'],
            ['type_id' => 7, 'move' => 'Cross Chop'],
            ['type_id' => 7, 'move' => 'double Kick'],
            ['type_id' => 7, 'move' => 'Drain Punch'],
            ['type_id' => 7, 'move' => 'Dynamic Punch'],
            ['type_id' => 7, 'move' => 'Jump Kick'],
            ['type_id' => 7, 'move' => 'Revenge'],
            ['type_id' => 7, 'move' => 'Reversal'],
            ['type_id' => 7, 'move' => 'Rock Smash'],
            ['type_id' => 7, 'move' => 'Quick Guard'],

            // Poison type moves (type_id = 8)
            ['type_id' => 8, 'move' => 'Poison Sting'],
            ['type_id' => 8, 'move' => 'Sludge'],
            ['type_id' => 8, 'move' => 'Acid'],
            ['type_id' => 8, 'move' => 'Toxic'],

            // Ground type moves (type_id = 9)
            ['type_id' => 9, 'move' => 'Earthquake'],
            ['type_id' => 9, 'move' => 'Dig'],
            ['type_id' => 9, 'move' => 'Fissure'],
            ['type_id' => 9, 'move' => 'Bonemerang'],

            // Flying type moves (type_id = 10)
            ['type_id' => 10, 'move' => 'Peck'],
            ['type_id' => 10, 'move' => 'Drill Peck'],
            ['type_id' => 10, 'move' => 'Sky Attack'],
            ['type_id' => 10, 'move' => 'Fly'],

            // Psychic type moves (type_id = 11)
            ['type_id' => 11, 'move' => 'Confusion'],
            ['type_id' => 11, 'move' => 'Psychic'],
            ['type_id' => 11, 'move' => 'Psybeam'],
            ['type_id' => 11, 'move' => 'Hypnosis'],
            ['type_id' => 11, 'move' => 'Future Sight'],
            ['type_id' => 11, 'move' => 'Psycho Cut'],

            // Bug type moves (type_id = 12)
            ['type_id' => 12, 'move' => 'Leech Life'],
            ['type_id' => 12, 'move' => 'String Shot'],
            ['type_id' => 12, 'move' => 'Pin Missile'],

            // Rock type moves (type_id = 13)
            ['type_id' => 13, 'move' => 'Rock Throw'],
            ['type_id' => 13, 'move' => 'Rock Slide'],
            ['type_id' => 13, 'move' => 'Sand Attack'],

            // Ghost type moves (type_id = 14)
            ['type_id' => 14, 'move' => 'Lick'],
            ['type_id' => 14, 'move' => 'Night Shade'],
            ['type_id' => 14, 'move' => 'Confuse Ray'],
            ['type_id' => 14, 'move' => 'Curse'],
            ['type_id' => 14, 'move' => 'Shadow Ball'],
            ['type_id' => 14, 'move' => 'Ominous Wind'],

            // Dragon type moves (type_id = 15)
            ['type_id' => 15, 'move' => 'Dragon Rage'],
            ['type_id' => 15, 'move' => 'Dragon Breath'],
            ['type_id' => 15, 'move' => 'Outrage'],
            ['type_id' => 15, 'move' => 'Draco Meteor'],
            ['type_id' => 15, 'move' => 'Dragon Ascent'],
            ['type_id' => 15, 'move' => 'Dragon Cheer'],
            ['type_id' => 15, 'move' => 'Dragon Claw'],
            ['type_id' => 15, 'move' => 'Dragon Darts'],
            ['type_id' => 15, 'move' => 'Dragon Energy'],
            ['type_id' => 15, 'move' => 'Dragon Hammer'],
            ['type_id' => 15, 'move' => 'Dragon Pulse'],
            ['type_id' => 15, 'move' => 'Dragon Rush'],
            ['type_id' => 15, 'move' => 'Dragon Tail'],
            ['type_id' => 15, 'move' => 'Dual Chop'],
            ['type_id' => 15, 'move' => 'Dynamax Cannon'],
            ['type_id' => 15, 'move' => 'Eternabeam'],
            ['type_id' => 15, 'move' => 'Fickle Beam'],
            ['type_id' => 15, 'move' => 'Glaive Rush'],


            // Dark type moves (type_id = 16)
            ['type_id' => 16, 'move' => 'Bite'],
            ['type_id' => 16, 'move' => 'Faint Attack'],
            ['type_id' => 16, 'move' => 'Dark Pulse'],
            ['type_id' => 16, 'move' => 'Feint'],
            ['type_id' => 16, 'move' => 'Crunch'],
            ['type_id' => 16, 'move' => 'Dark Void'],
            ['type_id' => 16, 'move' => 'Darkest Lariat'],
            ['type_id' => 16, 'move' => 'Jaw Lock'],

            // Steel type moves (type_id = 17)
            ['type_id' => 17, 'move' => 'Metal Claw'],
            ['type_id' => 17, 'move' => 'Steel Wing'],
            ['type_id' => 17, 'move' => 'Iron Tail'],
            ['type_id' => 17, 'move' => 'Magnet Bomb'],
            ['type_id' => 17, 'move' => 'Bullet Punch'],
            ['type_id' => 17, 'move' => 'Corkscrew Crash'],
            ['type_id' => 17, 'move' => 'Flash Cannon'],
            ['type_id' => 17, 'move' => 'Gear Grind'],
            ['type_id' => 17, 'move' => 'Gear Up'],
            ['type_id' => 17, 'move' => 'Gyro Ball'],
            ['type_id' => 17, 'move' => 'Iron defense'],
            ['type_id' => 17, 'move' => 'Iron Head'],

            // Fairy type moves (type_id = 18)
            ['type_id' => 18, 'move' => 'Fairy Wind'],
            ['type_id' => 18, 'move' => 'Moonblast'],
            ['type_id' => 18, 'move' => 'Dazzling Gleam'],
            ['type_id' => 18, 'move' => 'Play Rough'],
            ['type_id' => 18, 'move' => 'Charm'],
            ['type_id' => 18, 'move' => 'Fairy Lock'],
            ['type_id' => 18, 'move' => 'Fleur Cannon'],
            ['type_id' => 18, 'move' => 'Floral Healing'],
            ['type_id' => 18, 'move' => 'Flower Shield'],
        ];

        DB::table('possible_moves')->insert($moves);
    }
}
