<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Produk elektronik dan gadget',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Pakaian dan aksesoris fashion',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Makanan & Minuman',
                'slug' => 'makanan-minuman',
                'description' => 'Produk makanan dan minuman',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Perawatan Pribadi',
                'slug' => 'perawatan-pribadi',
                'description' => 'Produk perawatan tubuh dan kecantikan',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Peralatan Rumah Tangga',
                'slug' => 'peralatan-rumah-tangga',
                'description' => 'Peralatan dan kebutuhan rumah tangga',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Buku & Media',
                'slug' => 'buku-media',
                'description' => 'Buku, majalah, dan media digital',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Hewan',
                'slug' => 'hewan',
                'description' => 'Produk dan perlengkapan hewan peliharaan',
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
