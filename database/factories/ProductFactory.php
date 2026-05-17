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
     * @return array
     */
    public function definition(): array
    {
        $productTypes = ['1', '2', '3'];
        return [
            'artist'=>$this->faker->word(),
            'title'=>$this->faker->words(3,true),
            'price'=>rand(0,999),
            'product_type_id'=>$this->faker->randomElement($productTypes),

        ];
    }
}
