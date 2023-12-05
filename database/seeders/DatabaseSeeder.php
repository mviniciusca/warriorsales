<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use App\Models\User;
use Database\Factories\StockFactory;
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
        Product::factory(10)
            ->hasAttribute(1)
            ->hasStock(1)
            ->create();
    }
}
