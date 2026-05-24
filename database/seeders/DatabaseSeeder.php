<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@petshop.com'],
            [
                'name' => 'Admin Petshop',
                'password' => Hash::make('password'),
            ],
        );

        $products = [
            ['code' => 'PK-2001', 'name' => 'Organic Puppy Kibble 2kg', 'category' => 'Pet Food', 'price' => 24500, 'stock' => 12, 'description' => 'Makanan anak anjing organik dengan nutrisi lengkap.'],
            ['code' => 'TOY-442', 'name' => 'Heavy Duty Rope Toy', 'category' => 'Toys', 'price' => 12000, 'stock' => 18, 'description' => 'Mainan tali kuat untuk anjing aktif.'],
            ['code' => 'COL-009', 'name' => 'Velvet Cat Collar Blue', 'category' => 'Accessories', 'price' => 8990, 'stock' => 5, 'description' => 'Kalung kucing beludru dengan lonceng kecil.'],
            ['code' => 'GRO-112', 'name' => 'Eco-Friendly Pet Shampoo', 'category' => 'Grooming', 'price' => 15500, 'stock' => 9, 'description' => 'Sampo lembut untuk perawatan bulu hewan peliharaan.'],
            ['code' => 'TR-005', 'name' => 'Minty Dental Treats', 'category' => 'Pet Food', 'price' => 5250, 'stock' => 4, 'description' => 'Camilan dental dengan aroma mint.'],
            ['code' => 'MED-021', 'name' => 'Vitamin Bulu Kucing', 'category' => 'Medicine', 'price' => 32000, 'stock' => 7, 'description' => 'Suplemen untuk menjaga kesehatan bulu kucing.'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['code' => $product['code']], $product);
        }
    }
}
