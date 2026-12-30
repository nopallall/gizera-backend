<?php

use App\Filament\Resources\Industries\Pages\ManageIndustries;
use App\Models\CaseStudy;
use App\Models\Industry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('unauthenticated guest is redirected from industries resource to admin login', function () {
    $this->get('/admin/industries')
        ->assertRedirect('/admin/login');
});

test('admin can create and edit an industry', function () {
    $this->actingAs($this->user);

    Livewire::test(ManageIndustries::class)
        ->callAction('create', [
            'name' => 'Energi & Pertambangan',
            'slug' => 'energi-pertambangan',
        ])
        ->assertHasNoActionErrors();

    $industry = Industry::where('slug', 'energi-pertambangan')->first();
    expect($industry)->not->toBeNull()
        ->and($industry->name)->toBe('Energi & Pertambangan');

    Livewire::test(ManageIndustries::class)
        ->callTableAction('edit', $industry, [
            'name' => 'Energi Terbarukan',
            'slug' => 'energi-terbarukan',
        ])
        ->assertHasNoTableActionErrors();

    expect($industry->refresh()->name)->toBe('Energi Terbarukan')
        ->and($industry->slug)->toBe('energi-terbarukan');
});

test('industry validation rejects empty fields and duplicate slug', function () {
    Industry::create([
        'name' => 'Teknologi Enterprise',
        'slug' => 'teknologi-enterprise',
    ]);

    $this->actingAs($this->user);

    Livewire::test(ManageIndustries::class)
        ->callAction('create', [
            'name' => '',
            'slug' => '',
        ])
        ->assertHasActionErrors(['name', 'slug']);

    Livewire::test(ManageIndustries::class)
        ->callAction('create', [
            'name' => 'Teknologi Lain',
            'slug' => 'teknologi-enterprise',
        ])
        ->assertHasActionErrors(['slug']);
});

test('industry cannot be deleted if used by case studies but can be deleted when unused', function () {
    $usedIndustry = Industry::create([
        'name' => 'Keuangan',
        'slug' => 'keuangan',
    ]);
    $unusedIndustry = Industry::create([
        'name' => 'Pendidikan',
        'slug' => 'pendidikan',
    ]);

    CaseStudy::factory()->create([
        'industry_id' => $usedIndustry->id,
    ]);

    $this->actingAs($this->user);

    Livewire::test(ManageIndustries::class)
        ->callTableAction('delete', $usedIndustry);

    expect(Industry::find($usedIndustry->id))->not->toBeNull();

    Livewire::test(ManageIndustries::class)
        ->callTableAction('delete', $unusedIndustry);

    expect(Industry::find($unusedIndustry->id))->toBeNull();
});
