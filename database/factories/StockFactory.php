<?php

namespace Database\Factories;

use App\Models\StockSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Stock>
 */
class StockFactory extends Factory {
    /**
     * Define the model's default state.
     * TODO: work from here
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'quantity' => $this->faker->numberBetween(1, 10),
            'barcode' => $this->faker->ean13,
            'sku' => $this->faker->unique()->ean13,
            'security_quantity' => $this->faker->numberBetween(1, 10),
            'status' => $this->faker->randomElement(['in stock', 'out of stock', 'low stock', 'pre-order', 'back-order', 'discontinued']),
        ];
    }

}
