<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app->make(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    public function test_authenticated_guest_can_create_order(): void
    {
        /** @var User $vendor */
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'stock_quantity' => 100,
        ]);

        /** @var User $guest */
        $guest = User::factory()->create();
        $guest->assignRole('guest');
        $token = Auth::guard('api')->login($guest);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/orders', [
                'product_id' => $product->id,
                'quantity' => 5,
            ]);

        $response->assertStatus(201)
            ->assertJson(['message' => 'Order created successfully']);
    }

    public function test_order_creation_fails_with_insufficient_stock(): void
    {
        /** @var User $vendor */
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $product = Product::factory()->create([
            'vendor_id' => $vendor->id,
            'stock_quantity' => 5,
        ]);

        /** @var User $guest */
        $guest = User::factory()->create();
        $guest->assignRole('guest');
        $token = Auth::guard('api')->login($guest);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/orders', [
                'product_id' => $product->id,
                'quantity' => 10,
            ]);

        $response->assertStatus(422);
    }

    public function test_authenticated_guest_can_list_own_orders(): void
    {
        /** @var User $vendor */
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        /** @var User $guest */
        $guest = User::factory()->create();
        $guest->assignRole('guest');
        Order::factory()->count(3)->create([
            'user_id' => $guest->id,
            'product_id' => $product->id,
        ]);
        $token = Auth::guard('api')->login($guest);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/orders');

        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_authenticated_vendor_can_list_vendor_orders(): void
    {
        /** @var User $vendor */
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        /** @var User $guest */
        $guest = User::factory()->create();
        $guest->assignRole('guest');
        Order::factory()->count(3)->create([
            'user_id' => $guest->id,
            'product_id' => $product->id,
        ]);
        $token = Auth::guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/vendor/orders');

        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_authenticated_vendor_can_update_order_status(): void
    {
        /** @var User $vendor */
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        /** @var User $guest */
        $guest = User::factory()->create();
        $guest->assignRole('guest');
        $order = Order::factory()->create([
            'user_id' => $guest->id,
            'product_id' => $product->id,
            'status' => 'pending',
        ]);
        $token = Auth::guard('api')->login($vendor);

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
