<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpaceSeeder extends Seeder
{
    /**
     * Seed the spaces table with cafe tables and private rooms.
     */
    public function run(): void
    {
        DB::table('spaces')->insert([
            // Standard tables
            ['name' => 'Table 1', 'type' => 'standard', 'capacity' => 4, 'description' => 'Cozy corner table for small groups.'],
            ['name' => 'Table 2', 'type' => 'standard', 'capacity' => 4, 'description' => 'Standard table near the window.'],
            ['name' => 'Table 3', 'type' => 'standard', 'capacity' => 4, 'description' => 'Standard table by the bookshelf.'],
            ['name' => 'Table 4', 'type' => 'standard', 'capacity' => 6, 'description' => 'Larger standard table for medium groups.'],
            ['name' => 'Table 5', 'type' => 'standard', 'capacity' => 6, 'description' => 'Standard table in the main hall.'],
            // Premium tables
            ['name' => 'Table 6', 'type' => 'premium', 'capacity' => 6, 'description' => 'Premium table with extra board game storage.'],
            ['name' => 'Table 7', 'type' => 'premium', 'capacity' => 6, 'description' => 'Premium table with padded seating.'],
            ['name' => 'Table 8', 'type' => 'premium', 'capacity' => 8, 'description' => 'Large premium table for bigger groups.'],
            // Private rooms
            ['name' => "Dragon's Den", 'type' => 'private', 'capacity' => 8, 'description' => 'Fantasy-themed private room for epic quests.'],
            ['name' => 'The Vault',    'type' => 'private', 'capacity' => 6, 'description' => 'Retro arcade-styled private gaming room.'],
            ['name' => 'Starship',     'type' => 'private', 'capacity' => 10, 'description' => 'Sci-fi lounge for large adventuring parties.'],
        ]);
    }
}
