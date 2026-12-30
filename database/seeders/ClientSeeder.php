<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            ['name' => 'CV Berkah Alam', 'source' => 'CV Berkah Alam.png', 'order' => 1],
            ['name' => 'PT Asyraf Nusantara Daya', 'source' => 'PT Asyraf Nusantara Daya.png', 'order' => 2],
            ['name' => 'PT Cipta Lingkungan Lestari', 'source' => 'PT Cipta Lingkungan Lestari.png', 'order' => 3],
            ['name' => 'PT Dinamika', 'source' => 'PT Dinamika.png', 'order' => 4],
            ['name' => 'PT Moba Inspirasi Nusantara', 'source' => 'PT Moba Inspirasi Nusantara.png', 'order' => 5],
            ['name' => 'Quinland Group', 'source' => 'Quinland Group.png', 'order' => 6],
            ['name' => 'RTQ Al-Fath', 'source' => 'RTQ ALFATH.png', 'order' => 7],
        ];

        $disk = Storage::disk((string) config('media.logo.disk', 'public'));

        foreach ($clients as $item) {
            if (Client::query()->where('name', $item['name'])->exists()) {
                continue;
            }

            $targetPath = 'clients/'.Str::slug($item['name']).'.png';
            $sourceFile = base_path('Gizera Web/assets/'.$item['source']);

            if (is_file($sourceFile) && ! $disk->exists($targetPath)) {
                $contents = file_get_contents($sourceFile);
                if ($contents !== false) {
                    $disk->put($targetPath, $contents, 'public');
                }
            }

            Client::query()->create([
                'name' => $item['name'],
                'logo' => $targetPath,
                'website_url' => null,
                'display_order' => $item['order'],
                'is_active' => true,
            ]);
        }
    }
}
