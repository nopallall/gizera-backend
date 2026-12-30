<?php

use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('services index returns only active services ordered by display_order ascending', function () {
    Service::factory()->create([
        'title' => 'Layanan Kedua',
        'slug' => 'layanan-kedua',
        'display_order' => 2,
        'is_active' => true,
        'image' => 'services/kedua.webp',
    ]);

    Service::factory()->create([
        'title' => 'Layanan Pertama',
        'slug' => 'layanan-pertama',
        'display_order' => 1,
        'is_active' => true,
        'image' => 'services/pertama.webp',
    ]);

    Service::factory()->create([
        'title' => 'Layanan Nonaktif',
        'slug' => 'layanan-nonaktif',
        'display_order' => 0,
        'is_active' => false,
    ]);

    $response = $this->getJson('/api/v1/services');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Data berhasil diambil',
        ])
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.slug', 'layanan-pertama')
        ->assertJsonPath('data.1.slug', 'layanan-kedua')
        ->assertJsonPath('data.0.image', url('/storage/services/pertama.webp'))
        ->assertJsonMissingPath('data.0.deleted_at');
});

test('service detail returns active service by slug with casted json fields', function () {
    $service = Service::factory()->create([
        'title' => 'Transformasi Digital',
        'slug' => 'transformasi-digital',
        'icon' => 'digital',
        'image' => 'services/digital.webp',
        'image_position' => '50% 50%',
        'overview' => ['Paragraf 1', 'Paragraf 2'],
        'scope' => [
            'intro' => 'Intro scope',
            'items' => ['Item 1', 'Item 2'],
            'footer' => 'Footer scope',
        ],
        'approach' => ['Pendekatan 1'],
        'why_important' => ['Penting 1'],
        'results' => [
            'intro' => 'Intro hasil',
            'items' => ['Hasil 1'],
        ],
        'is_active' => true,
    ]);

    expect($service->overview)->toBeArray()
        ->and($service->scope)->toBeArray()
        ->and($service->approach)->toBeArray()
        ->and($service->why_important)->toBeArray()
        ->and($service->results)->toBeArray();

    $response = $this->getJson('/api/v1/services/transformasi-digital');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => [
                'id' => $service->id,
                'title' => 'Transformasi Digital',
                'slug' => 'transformasi-digital',
                'icon' => 'digital',
                'image' => url('/storage/services/digital.webp'),
                'image_position' => '50% 50%',
                'overview' => ['Paragraf 1', 'Paragraf 2'],
                'scope' => [
                    'intro' => 'Intro scope',
                    'items' => ['Item 1', 'Item 2'],
                    'footer' => 'Footer scope',
                ],
                'approach' => ['Pendekatan 1'],
                'why_important' => ['Penting 1'],
                'results' => [
                    'intro' => 'Intro hasil',
                    'items' => ['Hasil 1'],
                ],
            ],
        ]);
});

test('service detail returns 404 for inactive, missing, or soft-deleted service', function () {
    Service::factory()->create([
        'slug' => 'nonaktif',
        'is_active' => false,
    ]);

    $deleted = Service::factory()->create([
        'slug' => 'terhapus',
        'is_active' => true,
    ]);
    $deleted->delete();

    $this->getJson('/api/v1/services/nonaktif')->assertNotFound();
    $this->getJson('/api/v1/services/tidak-ada')->assertNotFound();
    $this->getJson('/api/v1/services/terhapus')->assertNotFound();

    expect(Service::withTrashed()->where('slug', 'terhapus')->exists())->toBeTrue();
});

test('service rejects disallowed icon keys and arbitrary image_position css', function () {
    expect(fn () => Service::factory()->create(['icon' => 'invalid-icon']))
        ->toThrow(ValidationException::class);

    expect(fn () => Service::factory()->create(['image_position' => '50% 50%; background: url(evil)']))
        ->toThrow(ValidationException::class);
});

test('service seeder seeds 5 actual services idempotently without overwriting admin edits', function () {
    (new ServiceSeeder)->run();

    expect(Service::query()->count())->toBe(5);

    $service = Service::query()->where('slug', 'transformasi-digital')->firstOrFail();
    $service->update(['tagline' => 'Tagline Diubah Admin']);

    (new ServiceSeeder)->run();

    expect(Service::query()->count())->toBe(5)
        ->and($service->refresh()->tagline)->toBe('Tagline Diubah Admin');
});

test('admin can manage services via filament resource', function () {
    $this->get('/admin/services')->assertRedirect('/admin/login');

    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(ListServices::class)->assertSuccessful();

    Livewire::test(CreateService::class)
        ->fillForm([
            'title' => 'Audit Sistem & Keamanan Siber',
            'slug' => 'audit-sistem-keamanan-siber',
            'tagline' => 'Audit menyeluruh dan pengamanan aset digital.',
            'icon' => 'system',
            'image_position' => 'center center',
            'display_order' => 6,
            'is_featured' => false,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $created = Service::query()->where('slug', 'audit-sistem-keamanan-siber')->firstOrFail();

    Livewire::test(EditService::class, ['record' => $created->getRouteKey()])
        ->fillForm([
            'title' => 'Audit Sistem Diperbarui',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($created->refresh()->title)->toBe('Audit Sistem Diperbarui');
});

test('admin can create and update service seo metadata via filament resource', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(CreateService::class)
        ->fillForm([
            'title' => 'Layanan Cloud Enterprise',
            'slug' => 'layanan-cloud-enterprise',
            'tagline' => 'Solusi cloud terintegrasi untuk perusahaan.',
            'description' => 'Deskripsi layanan cloud enterprise.',
            'icon' => 'infrastructure',
            'image_position' => '50% 50%',
            'display_order' => 7,
            'is_featured' => false,
            'is_active' => true,
            'seo_title' => 'Layanan Cloud Enterprise Terbaik | Gizera',
            'seo_description' => 'Optimalkan infrastruktur bisnis dengan layanan cloud enterprise dari Gizera.',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $created = Service::query()->where('slug', 'layanan-cloud-enterprise')->firstOrFail();

    expect($created->seo_title)->toBe('Layanan Cloud Enterprise Terbaik | Gizera')
        ->and($created->seo_description)->toBe('Optimalkan infrastruktur bisnis dengan layanan cloud enterprise dari Gizera.');

    Livewire::test(EditService::class, ['record' => $created->getRouteKey()])
        ->fillForm([
            'seo_title' => 'Cloud Enterprise Gizera — Updated',
            'seo_description' => 'Deskripsi SEO cloud enterprise yang telah diperbarui.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $created->refresh();

    expect($created->seo_title)->toBe('Cloud Enterprise Gizera — Updated')
        ->and($created->seo_description)->toBe('Deskripsi SEO cloud enterprise yang telah diperbarui.');
});

test('service form validates max length for seo_title and seo_description', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(CreateService::class)
        ->fillForm([
            'title' => 'Layanan Validasi SEO',
            'slug' => 'layanan-validasi-seo',
            'display_order' => 8,
            'is_active' => true,
            'seo_title' => str_repeat('a', 256),
            'seo_description' => str_repeat('b', 501),
        ])
        ->call('create')
        ->assertHasFormErrors([
            'seo_title' => 'max',
            'seo_description' => 'max',
        ]);
});

test('service detail api returns custom seo metadata and falls back when null', function () {
    Service::factory()->create([
        'title' => 'Layanan Dengan SEO',
        'slug' => 'layanan-dengan-seo',
        'description' => 'Deskripsi layanan dengan SEO.',
        'seo_title' => 'Custom SEO Title Layanan',
        'seo_description' => 'Custom SEO Description Layanan.',
        'is_active' => true,
    ]);

    Service::factory()->create([
        'title' => 'Layanan Tanpa SEO',
        'slug' => 'layanan-tanpa-seo',
        'tagline' => 'Tagline layanan tanpa SEO.',
        'description' => 'Deskripsi fallback layanan tanpa SEO.',
        'seo_title' => null,
        'seo_description' => null,
        'is_active' => true,
    ]);

    $this->getJson('/api/v1/services/layanan-dengan-seo')
        ->assertOk()
        ->assertJsonPath('data.seo_title', 'Custom SEO Title Layanan')
        ->assertJsonPath('data.seo_description', 'Custom SEO Description Layanan.');

    $this->getJson('/api/v1/services/layanan-tanpa-seo')
        ->assertOk()
        ->assertJsonPath('data.seo_title', 'Layanan Tanpa SEO')
        ->assertJsonPath('data.seo_description', 'Deskripsi fallback layanan tanpa SEO.');
});
