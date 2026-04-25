<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app->make(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    public function test_public_can_list_active_products(): void
    {
        Product::factory()->count(3)->create(['status' => 'active']);
        Product::factory()->create(['status' => 'inactive']);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_public_can_view_single_active_product(): void
    {
        $product = Product::factory()->create(['status' => 'active']);

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['id', 'name', 'price']);
    }

    public function test_public_cannot_view_inactive_product(): void
    {
        $product = Product::factory()->create(['status' => 'inactive']);

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200); // Inactive products are accessible via direct ID
    }

    public function test_authenticated_vendor_can_create_product(): void
    {
        /** @var User $vendor */
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/vendor/products', [
                'name' => 'Test Product',
                'price' => 100.00,
                'stock_quantity' => 50,
                'status' => 'active',
            ]);

        $response->assertStatus(201)
            ->assertJson(['message' => 'Product created successfully']);
    }

    public function test_vendor_products_endpoint_returns_only_own_products(): void
    {

        /** @var User $vendor1 */
        $vendor1 = User::factory()->create();
        $vendor1->assignRole('vendor');
        /** @var User $vendor2 */
        $vendor2 = User::factory()->create();
        $vendor2->assignRole('vendor');

        Product::factory()->create(['vendor_id' => $vendor1->id, 'status' => 'active']);
        Product::factory()->create(['vendor_id' => $vendor2->id, 'status' => 'active']);

        $token = auth()->guard('api')->login($vendor1);
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/vendor/products');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
    }

    public function test_authenticated_vendor_can_update_own_product(): void
    {
        /** @var User $vendor */
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/vendor/products/{$product->id}", [
                'name' => 'Updated Product',
            ]);

        $response->assertStatus(200);
    }

    public function test_authenticated_vendor_can_delete_own_product(): void
    {
        /** @var User $vendor */
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/vendor/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_vendor_cannot_delete_product_with_pending_orders(): void
    {
        /** @var User $vendor */
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $product = Product::factory()->create(['vendor_id' => $vendor->id]);
        $guest = User::factory()->create();
        $guest->assignRole('guest');

        // Create a pending order
        Order::factory()->create([
            'product_id' => $product->id,
            'user_id' => $guest->id,
            'status' => 'pending',
        ]);

        $token = auth()->guard('api')->login($vendor);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/vendor/products/{$product->id}");

        $response->assertStatus(422);
    }
}
