<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create 5 Categories, and each category will have 10 products
        // (We only need to do this once!)
        \App\Models\Category::factory(5)
            ->hasProducts(10)
            ->create();

        // 2. Get all products created so we can link them to orders
        $products = \App\Models\Product::all();

        // 3. Create 10 Customers, each with 3 Orders
        \App\Models\Customer::factory(10)
            ->has(
                \App\Models\Order::factory()
                    ->count(3)
                    ->afterCreating(function ($order) use ($products) {
                        // 4. Attach 1 to 3 random products to each order
                        $order->products()->attach(
                            $products->random(rand(1, 3))->pluck('id')->toArray(),
                            ['quantity' => rand(1, 5)]
                        );
                    })
            )
            ->create();
    }
}
