<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LegoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Lego::create ([
            'name' => 'LEGO Star Wars Millennium Falcon',
            'description' => 'The LEGO Star Wars Millennium Falcon is a highly detailed and iconic model of the famous spaceship from the Star Wars franchise. It features intricate design elements, including a rotating turret, opening cockpit, and detailed interior. This set is perfect for both LEGO enthusiasts and Star Wars fans alike.',
            'price' => 159.99,
            'stock' => 5,
            'exclusive' => true,
        ]);

        \App\Models\Lego::factory(5)->create([
            'exclusive' => true,
        ]);

        \App\Models\Lego::insert([
            [
                'name' => 'LEGO Creator Expert Roller Coaster',
                'description' => 'The LEGO Creator Expert Roller Coaster is a thrilling and interactive set that allows you to build your own amusement park ride. It features a working chain lift, a spinning car, and a variety of colorful elements to create an exciting roller coaster experience.',
                'price' => 299.99,
                'stock' => 3,
                'exclusive' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'LEGO Technic Bugatti Chiron',
                'description' => 'The LEGO Technic Bugatti Chiron is a highly detailed and realistic model of the iconic sports car. It features a working gearbox, detailed engine, and authentic design elements that capture the essence of the Bugatti Chiron.',
                'price' => 349.99,
                'stock' => 2,
                'exclusive' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        \App\Models\Lego::factory(10)->create();
    }
}
