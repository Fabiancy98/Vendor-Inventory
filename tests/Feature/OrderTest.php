<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_vendor_can_create_order(): void
    {
        $vendor = Vendor::factory()->create();
        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'stock_quantity' => 100,
        ]);
        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/vendor/orders', [
                'product_id' => $product->id,
                'customer_name' => 'John Doe',
                'customer_email' => 'john@example.com',
                'quantity' => 5,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['order' => ['id', 'customer_name', 'total_price']]);
    }

    public function test_vendor_cannot_create_order_for_other_vendor_product(): void
    {
        $vendor1 = Vendor::factory()->create();
        $vendor2 = Vendor::factory()->create();
        $product = Product::factory()->create([
            'vendor_id' => $vendor2->id,
            'stock_quantity' => 100,
        ]);
        $token = auth()->guard('api')->login($vendor1);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/vendor/orders', [
                'product_id' => $product->id,
                'customer_name' => 'John Doe',
                'customer_email' => 'john@example.com',
                'quantity' => 5,
            ]);

        $response->assertStatus(403);
    }

    public function test_order_creation_fails_with_insufficient_stock(): void
    {
        $vendor = Vendor::factory()->create();
        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'stock_quantity' => 5,
        ]);
        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/vendor/orders', [
                'product_id' => $product->id,
                'customer_name' => 'John Doe',
                'customer_email' => 'john@example.com',
                'quantity' => 10,
            ]);

        $response->assertStatus(422);
    }

    public function test_authenticated_vendor_can_list_own_orders(): void
    {
        $vendor = Vendor::factory()->create();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        Order::factory()->count(3)->create([
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
        ]);
        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/vendor/orders');

        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_authenticated_vendor_can_update_order_status(): void
    {
        $vendor = Vendor::factory()->create();
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $order = Order::factory()->create([
            'vendor_id' => $vendor->id,
            'product_id' => $product->id,
            'status' => 'pending',
        ]);
        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/vendor/orders/{$order->id}/status", [
                'status' => 'confirmed',
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
        ]);
    }
}
