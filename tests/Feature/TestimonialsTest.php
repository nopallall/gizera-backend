<?php

use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\ImageOptimizationService;
use Database\Seeders\TestimonialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('testimonials index returns only active testimonials ordered by display_order with separate role and company', function () {
    Testimonial::factory()->create([
        'name' => 'Testi Kedua',
        'role' => 'CTO',
        'company' => null,
        'avatar' => null,
        'display_order' => 2,
        'is_active' => true,
    ]);

    Testimonial::factory()->create([
        'name' => 'Testi Pertama',
        'role' => 'CEO',
        'company' => 'PT Maju',
        'avatar' => 'testimonials/ceo.png',
        'display_order' => 1,
        'is_active' => true,
    ]);

    Testimonial::factory()->create([
        'name' => 'Testi Nonaktif',
        'display_order' => 0,
        'is_active' => false,
    ]);

    $response = $this->getJson('/api/v1/testimonials');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Data berhasil diambil',
        ])
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.name', 'Testi Pertama')
        ->assertJsonPath('data.0.role', 'CEO')
        ->assertJsonPath('data.0.company', 'PT Maju')
        ->assertJsonPath('data.0.avatar', url('/storage/testimonials/ceo.png'))
        ->assertJsonPath('data.1.name', 'Testi Kedua')
        ->assertJsonPath('data.1.company', null)
        ->assertJsonPath('data.1.avatar', null)
        ->assertJsonMissingPath('data.0.is_active');
});

test('testimonial avatar validation enforces 1:1 ratio and rejects non-square or invalid files', function () {
    $service = app(ImageOptimizationService::class);

    // Valid 1:1 square avatar
    $square = UploadedFile::fake()->image('avatar.png', 200, 200);
    $meta = $service->validateRasterAsset($square->getRealPath(), 'avatar', 'avatar', $square->getSize(), true);
    expect($meta['width'])->toBe(200)
        ->and($meta['height'])->toBe(200);

    // Non-square 16:9 image rejected for avatar
    $landscape = UploadedFile::fake()->image('wide.png', 800, 450);
    expect(fn () => $service->validateRasterAsset($landscape->getRealPath(), 'avatar', 'avatar', $landscape->getSize(), true))
        ->toThrow(ValidationException::class);
});

test('testimonial seeder seeds actual testimonials idempotently', function () {
    (new TestimonialSeeder)->run();

    expect(Testimonial::query()->count())->toBe(2);

    $first = Testimonial::query()->where('name', 'Amelia Rhodes')->firstOrFail();
    $first->update(['role' => 'COO Updated']);

    (new TestimonialSeeder)->run();

    expect(Testimonial::query()->count())->toBe(2)
        ->and($first->refresh()->role)->toBe('COO Updated');
});

test('admin can manage testimonials via filament resource without avatar', function () {
    Storage::fake('public');

    $this->get('/admin/testimonials')->assertRedirect('/admin/login');

    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(ManageTestimonials::class)
        ->callAction('create', [
            'quote' => 'Layanan sangat memuaskan.',
            'name' => 'Budi Santoso',
            'role' => 'IT Director',
            'company' => 'PT Nusantara',
            'display_order' => 1,
            'is_active' => true,
        ])
        ->assertHasNoActionErrors();

    $testimonial = Testimonial::query()->where('name', 'Budi Santoso')->first();
    expect($testimonial)->not->toBeNull()
        ->and($testimonial->avatar)->toBeNull();
});
