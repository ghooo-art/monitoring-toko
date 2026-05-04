<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Kategori
        $sembako = Category::create(['name' => 'Sembako']);
        $snack = Category::create(['name' => 'Camilan']);
        $sabun = Category::create(['name' => 'Alat Mandi']);

        // 2. Buat Produk
        Product::create([
            'category_id' => $sembako->id,
            'name' => 'Beras 1kg',
            'price' => 15000,
            'initial_stock' => 50,
            'stock' => 50
        ]);

        Product::create([
            'category_id' => $sembako->id,
            'name' => 'Minyak Goreng 1L',
            'price' => 18000,
            'initial_stock' => 20,
            'stock' => 20
        ]);

        Product::create([
            'category_id' => $sembako->id,
            'name' => 'Gula Pasir 1kg',
            'price' => 14000,
            'initial_stock' => 30,
            'stock' => 30
        ]);

        Product::create([
            'category_id' => $snack->id,
            'name' => 'Keripik Singkong',
            'price' => 5000,
            'initial_stock' => 100,
            'stock' => 100
        ]);

        Product::create([
            'category_id' => $sabun->id,
            'name' => 'Sabun Mandi Cair',
            'price' => 25000,
            'initial_stock' => 40,
            'stock' => 40
        ]);
    }
}
