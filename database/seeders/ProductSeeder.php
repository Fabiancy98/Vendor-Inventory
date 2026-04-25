<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = User::whereIn('email', ['vendor1@example.com', 'vendor2@example.com'])->get();

        foreach ($vendors as $vendor) {
            Product::create([
                'id' => (string) Str::uuid(),
                'vendor_id' => $vendor->id,
                'name' => 'Ankara Fabric - ' . $vendor->business_name,
                'description' => 'High quality Ankara fabric from ' . $vendor->business_name,
                'price' => 5000.00,
                'stock_quantity' => 100,
                'status' => 'active',
            ]);

            Product::create([
                'id' => (string) Str::uuid(),
                'vendor_id' => $vendor->id,
                'name' => 'Lace Material - ' . $vendor->business_name,
                'description' => 'Premium lace material from ' . $vendor->business_name,
                'price' => 7500.00,
                'stock_quantity' => 50,
                'status' => 'active',
            ]);

            Product::create([
                'id' => (string) Str::uuid(),
                'vendor_id' => $vendor->id,
                'name' => 'Chiffon Fabric - ' . $vendor->business_name,
                'description' => 'Lightweight chiffon fabric from ' . $vendor->business_name,
                'price' => 3500.00,
                'stock_quantity' => 75,
                'status' => 'active',
            ]);

            Product::create([
                'id' => (string) Str::uuid(),
                'vendor_id' => $vendor->id,
                'name' => 'Silk Material - ' . $vendor->business_name,
                'description' => 'Luxurious silk material from ' . $vendor->business_name,
                'price' => 12000.00,
                'stock_quantity' => 30,
                'status' => 'active',
            ]);

            Product::create([
                'id' => (string) Str::uuid(),
                'vendor_id' => $vendor->id,
                'name' => 'Cotton Fabric - ' . $vendor->business_name,
                'description' => 'Breathable cotton fabric from ' . $vendor->business_name,
                'price' => 2500.00,
                'stock_quantity' => 120,
                'status' => 'active',
            ]);

            Product::create([
                'id' => (string) Str::uuid(),
                'vendor_id' => $vendor->id,
                'name' => 'Velvet Fabric - ' . $vendor->business_name,
                'description' => 'Soft velvet fabric from ' . $vendor->business_name,
                'price' => 8500.00,
                'stock_quantity' => 40,
                'status' => 'active',
            ]);

            Product::create([
                'id' => (string) Str::uuid(),
                'vendor_id' => $vendor->id,
                'name' => 'Denim Material - ' . $vendor->business_name,
                'description' => 'Durable denim material from ' . $vendor->business_name,
                'price' => 4500.00,
                'stock_quantity' => 80,
                'status' => 'active',
            ]);
        }
    }
}
