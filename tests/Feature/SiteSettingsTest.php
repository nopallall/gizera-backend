<?php

use App\Filament\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('site settings can be retrieved with standard envelope and no internal fields', function () {
    SiteSetting::query()->create([
        'company_name' => 'Gizera',
        'phone' => '+62 21 5550199',
        'email' => 'hello@gizera.co.id',
        'address' => 'Jakarta Selatan',
        'whatsapp_number' => '6281234567890',
        'copyright_text' => '© 2026 Gizera. Seluruh hak cipta dilindungi.',
        'social_links' => [
            'linkedin' => [
                'label' => 'LinkedIn',
                'url' => 'https://linkedin.com/company/gizera',
            ],
        ],
    ]);

    $response = $this->getJson('/api/v1/site-settings');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => [
                'company_name' => 'Gizera',
                'phone' => '+62 21 5550199',
                'email' => 'hello@gizera.co.id',
                'address' => 'Jakarta Selatan',
                'whatsapp_number' => '6281234567890',
                'copyright_text' => '© 2026 Gizera. Seluruh hak cipta dilindungi.',
                'social_links' => [
                    'linkedin' => [
                        'label' => 'LinkedIn',
                        'url' => 'https://linkedin.com/company/gizera',
                    ],
                ],
            ],
        ])
        ->assertJsonMissingPath('data.id')
        ->assertJsonMissingPath('data.created_at')
        ->assertJsonMissingPath('data.updated_at');
});

test('site settings uses cache and invalidates cache on update', function () {
    Cache::flush();

    $settings = SiteSetting::query()->create([
        'company_name' => 'Gizera Awal',
        'copyright_text' => '© 2026 Gizera',
    ]);

    $this->getJson('/api/v1/site-settings')
        ->assertOk()
        ->assertJsonPath('data.company_name', 'Gizera Awal');

    expect(Cache::has(SiteSetting::CACHE_KEY))->toBeTrue();

    // Direct DB update without model event should still serve cached value
    SiteSetting::query()->whereKey($settings->id)->update(['company_name' => 'Gizera DB Direct']);
    $this->getJson('/api/v1/site-settings')
        ->assertOk()
        ->assertJsonPath('data.company_name', 'Gizera Awal');

    // Updating via Eloquent model invalidates cache
    $settings->refresh();
    $settings->update(['company_name' => 'Gizera Updated']);

    $this->getJson('/api/v1/site-settings')
        ->assertOk()
        ->assertJsonPath('data.company_name', 'Gizera Updated');
});

test('site settings enforces single row and seeder does not overwrite admin edits', function () {
    $first = SiteSetting::current();
    $second = SiteSetting::current();

    expect($first->id)->toBe($second->id)
        ->and(SiteSetting::query()->count())->toBe(1);

    expect(fn () => SiteSetting::query()->create(['company_name' => 'Duplicate']))
        ->toThrow(LogicException::class);

    $first->update(['company_name' => 'Gizera Custom Admin']);

    (new SiteSettingSeeder)->run();

    expect(SiteSetting::query()->count())->toBe(1)
        ->and(SiteSetting::current()->company_name)->toBe('Gizera Custom Admin');
});

test('admin can update site settings via filament page and dangerous urls are rejected', function () {
    $this->get('/admin/manage-site-settings')
        ->assertRedirect('/admin/login');

    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(ManageSiteSettings::class)
        ->fillForm([
            'company_name' => 'Gizera Indonesia',
            'email' => 'info@gizera.co.id',
            'phone' => '+6221123456',
            'whatsapp_number' => '628111222333',
            'address' => 'Jl. Sudirman No. 1, Jakarta',
            'copyright_text' => '© 2026 Gizera. Seluruh hak cipta dilindungi.',
            'social_links' => [
                'facebook' => ['label' => 'Facebook', 'url' => 'https://facebook.com/gizera'],
                'linkedin' => ['label' => 'LinkedIn', 'url' => 'https://linkedin.com/company/gizera'],
                'instagram' => ['label' => 'Instagram', 'url' => 'https://instagram.com/gizera'],
                'twitter' => ['label' => 'Twitter', 'url' => 'https://twitter.com/gizera'],
            ],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = SiteSetting::current();
    expect($settings->company_name)->toBe('Gizera Indonesia')
        ->and($settings->social_links['linkedin']['url'])->toBe('https://linkedin.com/company/gizera');

    Livewire::test(ManageSiteSettings::class)
        ->fillForm([
            'social_links' => [
                'facebook' => ['label' => 'Facebook', 'url' => 'javascript:alert(1)'],
            ],
        ])
        ->call('save')
        ->assertHasFormErrors(['social_links.facebook.url']);
});
