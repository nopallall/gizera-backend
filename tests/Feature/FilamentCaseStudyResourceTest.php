
<?php

use App\Filament\Resources\CaseStudies\CaseStudyResource;
use App\Filament\Resources\CaseStudies\Pages\CreateCaseStudy;
use App\Filament\Resources\CaseStudies\Pages\EditCaseStudy;
use App\Filament\Resources\CaseStudies\Pages\ListCaseStudies;
use App\Models\CaseStudy;
use App\Models\Industry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();

    $this->industry = Industry::create([
        'name' => 'Teknologi Enterprise',
        'slug' => 'teknologi-enterprise',
    ]);
});

test('unauthenticated guest is redirected to admin login', function () {
    $this->get('/admin/case-studies')
        ->assertRedirect('/admin/login');
});

test('admin can access case study list page', function () {
    $this->actingAs($this->user)
        ->get('/admin/case-studies')
        ->assertSuccessful();
});

test('admin can access create case study page', function () {
    $this->actingAs($this->user)
        ->get('/admin/case-studies/create')
        ->assertSuccessful();
});

test('admin can access edit case study page', function () {
    $caseStudy = CaseStudy::create([
        'industry_id' => $this->industry->id,
        'title' => 'Implementasi Sistem Informasi',
        'slug' => 'implementasi-sistem-informasi',
        'client_name' => 'Demo Client',
        'location' => 'Jakarta, Indonesia',
        'service_name' => 'Enterprise System Development',
        'result_metric' => 'Proses bisnis lebih terintegrasi',
        'challenge' => '<p>Tantangan bisnis</p>',
        'approach' => '<p>Solusi yang diterapkan</p>',
        'outcome' => '<p>Hasil implementasi</p>',
        'metrics' => [
            ['value' => '3', 'label' => 'Modul utama'],
            ['value' => '100%', 'label' => 'Data terintegrasi'],
            ['value' => '1', 'label' => 'Sistem terpusat'],
        ],
        'status' => 'draft',
    ]);

    $this->actingAs($this->user)
        ->get("/admin/case-studies/{$caseStudy->id}/edit")
        ->assertSuccessful();
});

test('livewire can render case study list and show records', function () {
    $caseStudy = CaseStudy::create([
        'industry_id' => $this->industry->id,
        'title' => 'Implementasi Sistem Informasi',
        'slug' => 'implementasi-sistem-informasi',
        'client_name' => 'Demo Client',
        'location' => 'Jakarta, Indonesia',
        'service_name' => 'Enterprise System Development',
        'result_metric' => 'Proses bisnis lebih terintegrasi',
        'challenge' => '<p>Tantangan bisnis</p>',
        'approach' => '<p>Solusi yang diterapkan</p>',
        'outcome' => '<p>Hasil implementasi</p>',
        'metrics' => [
            ['value' => '3', 'label' => 'Modul utama'],
            ['value' => '100%', 'label' => 'Data terintegrasi'],
            ['value' => '1', 'label' => 'Sistem terpusat'],
        ],
        'status' => 'draft',
    ]);

    $this->actingAs($this->user);

    Livewire::test(ListCaseStudies::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$caseStudy]);
});

test('livewire can create case study with required fields', function () {
    $this->actingAs($this->user);

    Livewire::test(CreateCaseStudy::class)
        ->fillForm([
            'title' => 'Implementasi Sistem Informasi Baru',
            'slug' => 'implementasi-sistem-informasi-baru',
            'industry_id' => $this->industry->id,
            'client_name' => 'Demo Client',
            'location' => 'Jakarta, Indonesia',
            'service_name' => 'Enterprise System Development',
            'result_metric' => 'Proses bisnis lebih terintegrasi',
            'challenge' => '<p>Tantangan bisnis</p>',
            'approach' => '<p>Solusi yang diterapkan</p>',
            'outcome' => '<p>Hasil implementasi</p>',
            'metrics' => [
                ['value' => '3', 'label' => 'Modul utama'],
                ['value' => '100%', 'label' => 'Data terintegrasi'],
                ['value' => '1', 'label' => 'Sistem terpusat'],
            ],
            'status' => 'draft',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(
        CaseStudy::where('slug', 'implementasi-sistem-informasi-baru')->exists()
    )->toBeTrue();
});

test('validation rejects empty required fields on case study creation', function () {
    $this->actingAs($this->user);

    Livewire::test(CreateCaseStudy::class)
        ->fillForm([
            'title' => '',
            'slug' => '',
            'industry_id' => null,
            'client_name' => '',
            'location' => '',
            'service_name' => '',
            'result_metric' => '',
            'challenge' => '',
            'approach' => '',
            'outcome' => '',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'title',
            'slug',
            'industry_id',
            'client_name',
            'location',
            'service_name',
            'result_metric',
            'challenge',
            'approach',
            'outcome',
        ]);
});

test('livewire can edit and update case study', function () {
    $caseStudy = CaseStudy::create([
        'industry_id' => $this->industry->id,
        'title' => 'Judul Sebelum Update',
        'slug' => 'judul-sebelum-update',
        'client_name' => 'Demo Client',
        'location' => 'Jakarta, Indonesia',
        'service_name' => 'Enterprise System Development',
        'result_metric' => 'Proses bisnis lebih terintegrasi',
        'challenge' => '<p>Tantangan bisnis</p>',
        'approach' => '<p>Solusi yang diterapkan</p>',
        'outcome' => '<p>Hasil implementasi</p>',
        'metrics' => [
            ['value' => '3', 'label' => 'Modul utama'],
            ['value' => '100%', 'label' => 'Data terintegrasi'],
            ['value' => '1', 'label' => 'Sistem terpusat'],
        ],
        'status' => 'draft',
    ]);

    $this->actingAs($this->user);

    Livewire::test(EditCaseStudy::class, [
        'record' => $caseStudy->getRouteKey(),
    ])
        ->fillForm([
            'title' => 'Judul Setelah Diperbarui',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($caseStudy->refresh()->title)
        ->toBe('Judul Setelah Diperbarui');
});

test('case study content is sanitized against script injection', function () {
    $caseStudy = new CaseStudy;

    $caseStudy->challenge = '<p>Konten aman</p><script>alert("XSS")</script>';
    $caseStudy->approach = '<p>Solusi aman</p><script>alert("XSS")</script>';
    $caseStudy->outcome = '<p>Hasil aman</p><script>alert("XSS")</script>';

    expect($caseStudy->challenge)->toBe('<p>Konten aman</p>')
        ->and($caseStudy->approach)->toBe('<p>Solusi aman</p>')
        ->and($caseStudy->outcome)->toBe('<p>Hasil aman</p>');
});

test('filament case study resource uses Portofolio labels', function () {
    expect(CaseStudyResource::getNavigationLabel())->toBe('Portofolio')
        ->and(CaseStudyResource::getModelLabel())->toBe('Portofolio')
        ->and(CaseStudyResource::getPluralModelLabel())->toBe('Portofolio');

    $this->actingAs($this->user)
        ->get('/admin/case-studies')
        ->assertSuccessful()
        ->assertSee('Portofolio');
});

test('livewire can save quote and seo fields on case study', function () {
    $this->actingAs($this->user);

    Livewire::test(CreateCaseStudy::class)
        ->fillForm([
            'title' => 'Portofolio Dengan Quote & SEO',
            'slug' => 'portofolio-dengan-quote-seo',
            'industry_id' => $this->industry->id,
            'client_name' => 'PT Mitra Digital',
            'location' => 'Bandung, Indonesia',
            'service_name' => 'Custom Software',
            'result_metric' => 'Efisiensi naik 45%',
            'challenge' => '<p>Tantangan integrasi</p>',
            'approach' => '<p>Pendekatan modular</p>',
            'outcome' => '<p>Hasil optimal</p>',
            'metrics' => [
                ['value' => '45%', 'label' => 'Efisiensi'],
                ['value' => '99.9%', 'label' => 'Uptime'],
                ['value' => '2x', 'label' => 'Kecepatan'],
            ],
            'quote' => [
                'text' => 'Kolaborasi sangat baik.',
                'name' => 'Andi Wijaya',
                'position' => 'CTO, PT Mitra Digital',
            ],
            'seo_title' => 'Portofolio PT Mitra Digital — Gizera',
            'seo_description' => 'Ringkasan SEO portofolio PT Mitra Digital.',
            'status' => 'draft',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $record = CaseStudy::where('slug', 'portofolio-dengan-quote-seo')->firstOrFail();

    expect($record->quote['name'] ?? null)->toBe('Andi Wijaya')
        ->and($record->seo_title)->toBe('Portofolio PT Mitra Digital — Gizera')
        ->and($record->seo_description)->toBe('Ringkasan SEO portofolio PT Mitra Digital.');
});
