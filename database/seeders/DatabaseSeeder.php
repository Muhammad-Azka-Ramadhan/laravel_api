<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);

        Category::create([
            'id' => 1,
            'name' => 'Komputer'
        ]);
        
        Category::create([
            'id' => 2,
            'name' => 'Elektronik'
        ]);

        Product::create([
            'name' => 'keyboard',
            'price' => 200000,
            'stock' => 20,
            'description' => 'keyboard nomor satu',
            'category_id' => 1
        ]);

        Product::create([
            'name' => 'monitor',
            'price' => 450000,
            'stock' => 10,
            'description' => 'monitor terbaik',
            'category_id' => 1
        ]);
    }
}
