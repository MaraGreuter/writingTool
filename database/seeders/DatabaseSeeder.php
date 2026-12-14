<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Character;
use App\Models\Category;
use App\Models\Relation;
use App\Models\Field;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([

            CharacterSeeder::class,
            CategorySeeder::class,
            RelationSeeder::class,
            FieldSeeder::class
        ]);
        // User::factory(10)->create();


        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
