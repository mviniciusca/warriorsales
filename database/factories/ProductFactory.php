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
            'name'        => $this->faker->unique->word,
            'slug'        => $this->faker->slug,
            'price'       => $this->faker->randomFloat(2, 100, 1000),
            'image'       => $this->faker->imageUrl(1280, 720),
            'description' => $this->faker->paragraph,
            'featured'    => $this->faker->boolean,
            'is_active'   => $this->faker->boolean,
            'brand_id'    => $this->faker->numberBetween(1, 5),
            'category_id' => $this->faker->numberBetween(1, 5),
        ];
    }
}
