<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ImageGallery>
 */
class ImageGalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'is_active' => $this->faker->boolean,
            'images' => json_encode([
                'https://tailwindui.com/img/ecommerce-images/product-page-04-detail-product-shot-01.jpg',
                'https://tailwindui.com/img/ecommerce-images/product-page-04-detail-product-shot-02.jpg',
                'https://tailwindui.com/img/ecommerce-images/product-page-04-detail-product-shot-03.jpg',
            ])
        ];
    }
}
