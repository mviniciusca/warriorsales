<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attribute>
 */
class AttributeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory()->create()->id,
            'size'       => $this->faker->randomElement([ 'S', 'M', 'L', 'XL' ]),
            'color'      => $this->faker->randomElement([ 'Red', 'Green', 'Blue', 'Yellow' ]),
            'weight'     => $this->faker->randomElement([ '100', '200', '300', '400' ]),
            'capacity'   => $this->faker->randomElement([ '1000', '1500', '', '400' ]),
            'dimension'  => $this->faker->randomElement([ '1x1x1', '2x2x2', '3x3x3', '4x4x4' ]),
            'power'      => $this->faker->randomElement([ '1', '2', '3', '4' ]),
            'voltage'    => $this->faker->randomElement([ '1', '2', '', '4' ]),
            'warranty'   => $this->faker->randomElement([ '3', '6', '12', '24', '' ]),


        ];
    }
}
