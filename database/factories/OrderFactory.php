<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        // Pick a random product so the 'not-null' error goes away
        $product = Product::inRandomOrder()->first() ?? Product::factory();
        $quantity = $this->faker->numberBetween(1, 5);

        return [
            'customer_id' => Customer::factory(),
            'product_id' => $product->id, // This fixes your error!
            'quantity' => $quantity,
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'total_amount' => $product->price * $quantity,
            'status' => $this->faker->randomElement(['pending', 'completed', 'cancelled']),
        ];
    }
}
