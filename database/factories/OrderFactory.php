<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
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
        $user = User::factory()->create();

        return [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'quantity' => fake()->numberBetween(1, 10),
            'unit_price' => $product->price,
            'total_price' => $product->price * fake()->numberBetween(1, 10),
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
}
