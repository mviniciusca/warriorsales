<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Stock>
 */
class StockFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quantity'          => $this->faker->numberBetween(1, 10),
            'barcode'           => $this->faker->ean13,
            'sku'               => $this->faker->unique()->ean13,
            'security_quantity' => $this->faker->numberBetween(1, 10),
        ];
    }
}
