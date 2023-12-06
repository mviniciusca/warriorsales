<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Brand>
 */
class BrandFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'        => $this->faker->unique->company,
            'slug'        => $this->faker->unique->slug,
            'description' => $this->faker->paragraph,
            'bg_image'    => $this->faker->imageUrl(1280, 720),
            'logo'        => 'https://tailwindui.com/img/ecommerce-images/category-page-07-product-0'
                . $this->faker->numberBetween(1, 6) .
                '.jpg',
            'website'     => $this->faker->url,
            'is_active'   => $this->faker->boolean,
        ];
    }
}
