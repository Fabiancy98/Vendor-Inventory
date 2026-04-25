<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        // Product permissions
        $createProduct = Permission::create(['name' => 'create product', 'guard_name' => 'api']);
        $editProduct = Permission::create(['name' => 'edit product', 'guard_name' => 'api']);
        $deleteProduct = Permission::create(['name' => 'delete product', 'guard_name' => 'api']);
        $viewProduct = Permission::create(['name' => 'view product', 'guard_name' => 'api']);
        $viewOwnProducts = Permission::create(['name' => 'view own products', 'guard_name' => 'api']);

        // Order permissions
        $createOrder = Permission::create(['name' => 'create order', 'guard_name' => 'api']);
        $viewOwnOrders = Permission::create(['name' => 'view own orders', 'guard_name' => 'api']);
        $editOwnOrders = Permission::create(['name' => 'edit own orders', 'guard_name' => 'api']);
        $viewVendorOrders = Permission::create(['name' => 'view vendor orders', 'guard_name' => 'api']);
        $updateOrderStatus = Permission::create(['name' => 'update order status', 'guard_name' => 'api']);

        // Create roles and assign permissions

        // 1. Guest (Normal User - can place orders)
        $guestRole = Role::create(['name' => 'guest', 'guard_name' => 'api']);
        $guestRole->givePermissionTo([
            $viewProduct,
            $createOrder,
            $viewOwnOrders,
            $editOwnOrders,
        ]);

        // 2. Vendor (Seller - can manage products and view orders)
        $vendorRole = Role::create(['name' => 'vendor', 'guard_name' => 'api']);
        $vendorRole->givePermissionTo([
            $createProduct,
            $editProduct,
            $deleteProduct,
            $viewOwnProducts,
            $viewProduct,
            $viewVendorOrders,
            $updateOrderStatus,
        ]);
    }
}
