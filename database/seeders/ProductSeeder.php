<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1, // Elektronik
                'name' => 'Smartphone Samsung Galaxy A54',
                'sku' => 'SM-A54-001',
                'slug' => 'smartphone-samsung-galaxy-a54',
                'description' => 'Smartphone dengan kamera 50MP dan baterai 5000mAh',
                'price' => 4500000.00,
                'cost' => 3500000.00,
                'stock' => 25,
                'reorder_level' => 5,
                'is_active' => true,
            ],
            [
                'category_id' => 1, // Elektronik
                'name' => 'Laptop ASUS VivoBook 14',
                'sku' => 'ASUS-VB14-001',
                'slug' => 'laptop-asus-vivobook-14',
                'description' => 'Laptop dengan prosesor Intel Core i5 dan RAM 8GB',
                'price' => 8500000.00,
                'cost' => 7000000.00,
                'stock' => 15,
                'reorder_level' => 3,
                'is_active' => true,
            ],
            [
                'category_id' => 2, // Fashion
                'name' => 'Kaos Polos Cotton Combed',
                'sku' => 'KPC-001',
                'slug' => 'kaos-polos-cotton-combed',
                'description' => 'Kaos polos berkualitas tinggi dari bahan cotton combed',
                'price' => 75000.00,
                'cost' => 50000.00,
                'stock' => 100,
                'reorder_level' => 20,
                'is_active' => true,
            ],
            [
                'category_id' => 2, // Fashion
                'name' => 'Sepatu Sneakers Nike Air Max',
                'sku' => 'NK-AM-001',
                'slug' => 'sepatu-sneakers-nike-air-max',
                'description' => 'Sepatu sneakers dengan teknologi Air Max untuk kenyamanan maksimal',
                'price' => 1200000.00,
                'cost' => 900000.00,
                'stock' => 30,
                'reorder_level' => 5,
                'is_active' => true,
            ],
            [
                'category_id' => 3, // Makanan & Minuman
                'name' => 'Indomie Goreng Original',
                'sku' => 'IND-GO-001',
                'slug' => 'indomie-goreng-original',
                'description' => 'Mie instan goreng dengan rasa original',
                'price' => 3500.00,
                'cost' => 2500.00,
                'stock' => 200,
                'reorder_level' => 50,
                'is_active' => true,
            ],
            [
                'category_id' => 3, // Makanan & Minuman
                'name' => 'Teh Botol Sosro 600ml',
                'sku' => 'TBS-600-001',
                'slug' => 'teh-botol-sosro-600ml',
                'description' => 'Minuman teh dalam kemasan botol 600ml',
                'price' => 5000.00,
                'cost' => 3500.00,
                'stock' => 150,
                'reorder_level' => 30,
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Perawatan Pribadi
                'name' => 'Sabun Mandi Lifebuoy',
                'sku' => 'LB-SM-001',
                'slug' => 'sabun-mandi-lifebuoy',
                'description' => 'Sabun mandi dengan formula antibakteri',
                'price' => 3500.00,
                'cost' => 2500.00,
                'stock' => 80,
                'reorder_level' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => 4, // Perawatan Pribadi
                'name' => 'Shampoo Head & Shoulders',
                'sku' => 'HS-SH-001',
                'slug' => 'shampoo-head-shoulders',
                'description' => 'Shampoo anti ketombe untuk rambut sehat',
                'price' => 15000.00,
                'cost' => 10000.00,
                'stock' => 60,
                'reorder_level' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => 5, // Peralatan Rumah Tangga
                'name' => 'Vacuum Cleaner Electrolux',
                'sku' => 'EL-VC-001',
                'slug' => 'vacuum-cleaner-electrolux',
                'description' => 'Vacuum cleaner dengan teknologi cyclonic untuk pembersihan efektif',
                'price' => 2500000.00,
                'cost' => 2000000.00,
                'stock' => 10,
                'reorder_level' => 2,
                'is_active' => true,
            ],
            [
                'category_id' => 5, // Peralatan Rumah Tangga
                'name' => 'Setrika Philips',
                'sku' => 'PH-ST-001',
                'slug' => 'setrika-philips',
                'description' => 'Setrika dengan uap untuk hasil setrika sempurna',
                'price' => 350000.00,
                'cost' => 250000.00,
                'stock' => 20,
                'reorder_level' => 5,
                'is_active' => true,
            ],
            [
                'category_id' => 6, // Buku & Media
                'name' => 'Buku "Atomic Habits" James Clear',
                'sku' => 'BK-AH-001',
                'slug' => 'buku-atomic-habits-james-clear',
                'description' => 'Buku self-help tentang membangun kebiasaan baik',
                'price' => 95000.00,
                'cost' => 70000.00,
                'stock' => 40,
                'reorder_level' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
