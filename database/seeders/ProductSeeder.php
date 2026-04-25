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
        }
    }
}
