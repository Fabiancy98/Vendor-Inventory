<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create vendor users
        $vendor1 = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Test Vendor 1',
            'email' => 'vendor1@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567890',
            'business_name' => 'Test Business 1',
        ]);
        $vendor1->assignRole('vendor');

        $vendor2 = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Test Vendor 2',
            'email' => 'vendor2@example.com',
            'password' => Hash::make('password'),
            'phone' => '+0987654321',
            'business_name' => 'Test Business 2',
        ]);
        $vendor2->assignRole('vendor');

        // Create guest users
        $guest1 = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Test Guest 1',
            'email' => 'guest1@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1111111111',
        ]);
        $guest1->assignRole('guest');

        $guest2 = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Test Guest 2',
            'email' => 'guest2@example.com',
            'password' => Hash::make('password'),
            'phone' => '+2222222222',
        ]);
        $guest2->assignRole('guest');
    }
}
