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
            'category_id' => \App\Models\Category::factory(), // This creates a category automatically!
            'name' => fake()->words(2, true),
            'product_code' => fake()->unique()->bothify('PROD-####'),
            'price' => fake()->randomFloat(2, 10, 1000), // Price between 10 and 1000
            'stock_quantity' => fake()->numberBetween(0, 100),
        ];
    }
}
