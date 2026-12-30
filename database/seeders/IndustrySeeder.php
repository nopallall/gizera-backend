<?php

namespace Database\Seeders;

use App\Models\Industry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IndustrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $industries = [
            'Keuangan & Investasi',
            'Manufaktur & Logistik',
            'Ritel Modern & E-Commerce',
            'Kesehatan & Layanan Medis',
            'Teknologi Enterprise',
        ];

        foreach ($industries as $name) {
            Industry::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}
