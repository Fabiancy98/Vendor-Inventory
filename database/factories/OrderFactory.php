<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $product = Product::factory()->create();

        return [
            'product_id' => $product->id,
            'vendor_id' => $product->vendor_id,
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'quantity' => fake()->numberBetween(1, 10),
            'unit_price' => $product->price,
            'total_price' => $product->price * fake()->numberBetween(1, 10),
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
}
