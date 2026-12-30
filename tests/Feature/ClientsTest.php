<?php

use App\Filament\Resources\Clients\Pages\ManageClients;
use App\Models\Client;
use App\Models\User;
use App\Services\ImageOptimizationService;
use Database\Seeders\ClientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('clients index returns only active clients ordered by display_order ascending', function () {
    Client::factory()->create([
        'name' => 'Client B',
        'logo' => 'clients/b.png',
        'website_url' => null,
        'display_order' => 2,
        'is_active' => true,
    ]);

    Client::factory()->create([
        'name' => 'Client A',
        'logo' => 'clients/a.png',
        'website_url' => 'https://client-a.example.com',
        'display_order' => 1,
        'is_active' => true,
    ]);

    Client::factory()->create([
        'name' => 'Client Inactive',
        'logo' => 'clients/inactive.png',
        'display_order' => 0,
        'is_active' => false,
    ]);

    $response = $this->getJson('/api/v1/clients');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Data berhasil diambil',
        ])
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.name', 'Client A')
        ->assertJsonPath('data.0.logo', url('/storage/clients/a.png'))
        ->assertJsonPath('data.0.website_url', 'https://client-a.example.com')
        ->assertJsonPath('data.1.name', 'Client B')
        ->assertJsonPath('data.1.website_url', null)
        ->assertJsonMissingPath('data.0.is_active')
        ->assertJsonMissingPath('data.0.created_at');
});

test('client logo validation accepts flexible raster png and rejects svg or non-image files', function () {
    $service = app(ImageOptimizationService::class);

    // Valid 200x80 logo (not 16:9, smaller than 800x450 — must pass for logos)
    $validPng = UploadedFile::fake()->image('logo.png', 200, 80);
    $meta = $service->validateRasterAsset($validPng->getRealPath(), 'logo', 'logo', $validPng->getSize(), false);
    expect($meta['mime'])->toBe('image/png')
        ->and($meta['width'])->toBe(200)
        ->and($meta['height'])->toBe(80);

    // Dangerous SVG must be rejected
    $svgPath = tempnam(sys_get_temp_dir(), 'svg_test_');
    file_put_contents($svgPath, '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
    try {
        expect(fn () => $service->validateRasterAsset($svgPath, 'logo', 'logo', filesize($svgPath), false))
            ->toThrow(ValidationException::class);
    } finally {
        @unlink($svgPath);
    }

    // Non-image text/php file disguised as png must be rejected
    $fakePngPath = tempnam(sys_get_temp_dir(), 'fake_png_');
    file_put_contents($fakePngPath, '<?php echo "evil"; ?>');
    try {
        expect(fn () => $service->validateRasterAsset($fakePngPath, 'logo', 'logo', filesize($fakePngPath), false))
            ->toThrow(ValidationException::class);
    } finally {
        @unlink($fakePngPath);
    }
});

test('client rejects dangerous website_url schemes', function () {
    expect(fn () => Client::factory()->create(['website_url' => 'javascript:alert(1)']))
        ->toThrow(ValidationException::class);
});

test('client seeder seeds 7 actual clients idempotently without overwriting admin edits', function () {
    Storage::fake('public');

    (new ClientSeeder)->run();

    expect(Client::query()->count())->toBe(7);

    $firstClient = Client::query()->where('name', 'CV Berkah Alam')->firstOrFail();
    $firstClient->update(['website_url' => 'https://berkahalam.example.com']);

    (new ClientSeeder)->run();

    expect(Client::query()->count())->toBe(7)
        ->and($firstClient->refresh()->website_url)->toBe('https://berkahalam.example.com');
});

test('admin can manage clients via filament resource', function () {
    Storage::fake('public');

    $this->get('/admin/clients')->assertRedirect('/admin/login');

    $user = User::factory()->create();
    $this->actingAs($user);

    $logo = UploadedFile::fake()->image('mitra.png', 240, 100);

    Livewire::test(ManageClients::class)
        ->callAction('create', [
            'name' => 'PT Mitra Sejahtera',
            'logo' => $logo,
            'website_url' => 'https://mitrasejahtera.co.id',
            'display_order' => 1,
            'is_active' => true,
        ])
        ->assertHasNoActionErrors();

    $client = Client::query()->where('name', 'PT Mitra Sejahtera')->first();
    expect($client)->not->toBeNull();

    Livewire::test(ManageClients::class)
        ->callTableAction('edit', $client, [
            'name' => 'PT Mitra Sejahtera Tbk',
            'website_url' => 'https://mitrasejahtera.co.id',
            'display_order' => 2,
            'is_active' => false,
        ])
        ->assertHasNoTableActionErrors();

    expect($client->refresh()->name)->toBe('PT Mitra Sejahtera Tbk')
        ->and($client->is_active)->toBeFalse();
});
