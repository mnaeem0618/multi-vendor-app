<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Products_model;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a vendor user if not exists
        $vendor = User::firstOrCreate(
            ['email' => 'vendor@example.com'],
            [
                'name' => 'Test Vendor',
                'password' => bcrypt('password'),
                'role' => 'vendor',
            ]
        );

        // Add sample products
        Products_model::create([
            'vendor_id'    => $vendor->id,
            'product_code' => uniqid('PRD-'),
            'title'        => 'Sample Product 1',
            'detail'       => 'This is the first test product.',
            'price'        => 29.99,
            'status'       => 'approved',
        ]);

        Products_model::create([
            'vendor_id'    => $vendor->id,
            'product_code' => uniqid('PRD-'),
            'title'        => 'Sample Product 2',
            'detail'       => 'This is the second test product.',
            'price'        => 59.99,
            'status'       => 'pending',
        ]);
    }
}
