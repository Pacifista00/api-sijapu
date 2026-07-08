<?php

namespace Database\Seeders;

use App\Models\Categories;
use App\Models\Category;
use App\Models\PlaceCategories;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Pemerintahan',
            'Pendidikan',
            'Kesehatan',
            'Tempat Ibadah',
            'Wisata',
            'UMKM',
            'Olahraga',
            'Transportasi',
            'Fasilitas Umum',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'name' => $category,
            ]);
        }
    }
}