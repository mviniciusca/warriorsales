<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique->word,
            'slug' => $this->faker->slug,
            'price' => $this->faker->randomFloat(2, 100, 1000),
            'image' => 'https://tailwindui.com/img/ecommerce-images/category-page-07-product-0'
                . $this->faker->numberBetween(1, 6) .
                '.jpg',
            'description' => $this->faker->paragraph,
            'featured' => $this->faker->boolean,
            'is_active' => $this->faker->boolean,
            'brand_id' => $this->faker->numberBetween(1, 5),
            'category_id' => $this->faker->numberBetween(1, 5),
        ];
    }
}
