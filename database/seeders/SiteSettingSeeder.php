<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (SiteSetting::query()->exists()) {
            return;
        }

        SiteSetting::query()->create([
            'company_name' => 'Gizera',
            'copyright_text' => '© 2026 Gizera. Seluruh hak cipta dilindungi.',
        ]);
    }
}
