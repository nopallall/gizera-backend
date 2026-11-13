<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Transformasi Digital',
                'slug' => 'transformasi-digital',
                'type' => 'article',
            ],
            [
                'name' => 'Konsultasi IT',
                'slug' => 'konsultasi-it',
                'type' => 'article',
            ],
            [
                'name' => 'Operasional & Sistem',
                'slug' => 'operasional-sistem',
                'type' => 'article',
            ],
            [
                'name' => 'Pengembangan Organisasi & SDM',
                'slug' => 'pengembangan-organisasi-sdm',
                'type' => 'article',
            ],
            [
                'name' => 'Kecerdasan Bisnis',
                'slug' => 'kecerdasan-bisnis',
                'type' => 'article',
            ],
            [
                'name' => 'Kepemimpinan Digital',
                'slug' => 'kepemimpinan-digital',
                'type' => 'article',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
