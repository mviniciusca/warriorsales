<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name'  => 'Sales',
            'email' => 'sales@test.dev',
        ]);

        Category::factory(5)->create();
        Brand::factory(27)->create();
        Product::factory(10)
            ->hasAttribute(1)
            ->hasImageGallery(1)
            ->hasStock()
            ->create();
    }
}
