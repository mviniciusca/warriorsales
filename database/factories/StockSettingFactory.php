<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockSetting>
 */
class StockSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'stock_status' => $this->faker->randomElement(['in-stock', 'out-of-stock', 'low-stock', 'pre-order', 'discontinued']),
            'stock_availability_date' => $this->faker->date('Y-m-d', 'now'),
            'stock_eda' => $this->faker->dateTimeBetween('now', '+1 year'),
        ];
    }
}
