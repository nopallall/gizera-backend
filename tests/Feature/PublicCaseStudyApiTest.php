<?php

use App\Models\CaseStudy;
use App\Models\Industry;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public case studies list returns successful paginated response', function () {
    $caseStudy = CaseStudy::factory()->published()->create();

    $response = $this->getJson('/api/v1/case-studies');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Case studies retrieved successfully',
        ])
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'slug',
                    'excerpt',
                    'client_name',
                    'location',
                    'service_name',
                    'result_metric',
                    'thumbnail',
                    'thumbnail_alt',
                    'published_at',
                    'industry' => [
                        'id',
                        'name',
                        'slug',
                    ],
                ],
            ],
            'meta' => [
                'current_page',
                'last_page',
                'per_page',
                'total',
            ],
        ])
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.id', $caseStudy->id);
});

test('public case study detail returns full data by slug', function () {
    $industry = Industry::factory()->create([
        'name' => 'Teknologi Enterprise',
        'slug' => 'teknologi-enterprise',
    ]);

    $caseStudy = CaseStudy::factory()->published()->create([
        'industry_id' => $industry->id,
        'title' => 'Implementasi Sistem Enterprise',
        'slug' => 'implementasi-sistem-enterprise',
        'challenge' => '<p>Tantangan integrasi data.</p>',
        'approach' => '<p>Membangun sistem terpusat.</p>',
        'outcome' => '<p>Data berhasil terintegrasi.</p>',
        'metrics' => [
            ['label' => 'Modul utama', 'value' => '3'],
        ],
        'seo_title' => 'Implementasi Sistem Enterprise Gizera',
        'seo_description' => 'Studi kasus implementasi sistem enterprise.',
    ]);

    $this->getJson('/api/v1/case-studies/'.$caseStudy->slug)
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Case study retrieved successfully',
            'data' => [
                'id' => $caseStudy->id,
                'title' => 'Implementasi Sistem Enterprise',
                'slug' => 'implementasi-sistem-enterprise',
                'challenge' => '<p>Tantangan integrasi data.</p>',
                'approach' => '<p>Membangun sistem terpusat.</p>',
                'outcome' => '<p>Data berhasil terintegrasi.</p>',
                'seo_title' => 'Implementasi Sistem Enterprise Gizera',
                'seo_description' => 'Studi kasus implementasi sistem enterprise.',
                'industry' => [
                    'id' => $industry->id,
                    'name' => 'Teknologi Enterprise',
                    'slug' => 'teknologi-enterprise',
                ],
            ],
        ])
        ->assertJsonStructure([
            'data' => [
                'metrics',
                'quote',
                'thumbnail',
                'thumbnail_alt',
                'og_image',
            ],
        ]);
});

test('public case study detail returns 404 when slug does not exist', function () {
    $this->getJson('/api/v1/case-studies/slug-tidak-terdaftar')
        ->assertNotFound()
        ->assertJson([
            'success' => false,
            'message' => 'Studi kasus tidak ditemukan.',
        ]);
});

test('draft case studies do not appear in list and cannot be accessed via detail endpoint', function () {
    $draft = CaseStudy::factory()->create([
        'status' => 'draft',
        'slug' => 'case-study-masih-draft',
    ]);

    $this->getJson('/api/v1/case-studies')
        ->assertOk()
        ->assertJsonCount(0, 'data');

    $this->getJson('/api/v1/case-studies/'.$draft->slug)
        ->assertNotFound();
});

test('scheduled case studies do not appear before publication date', function () {
    $scheduled = CaseStudy::factory()->scheduled()->create([
        'slug' => 'case-study-terjadwal',
    ]);

    $this->getJson('/api/v1/case-studies')
        ->assertOk()
        ->assertJsonCount(0, 'data');

    $this->getJson('/api/v1/case-studies/'.$scheduled->slug)
        ->assertNotFound();
});

test('published case studies with future publication date do not appear', function () {
    $futureCaseStudy = CaseStudy::factory()->create([
        'status' => 'published',
        'published_at' => now()->addDays(2),
        'slug' => 'case-study-masa-depan',
    ]);

    $this->getJson('/api/v1/case-studies')
        ->assertOk()
        ->assertJsonCount(0, 'data');

    $this->getJson('/api/v1/case-studies/'.$futureCaseStudy->slug)
        ->assertNotFound();
});

test('published case studies whose publication date is reached appear in list and detail', function () {
    $published = CaseStudy::factory()->published()->create([
        'slug' => 'case-study-sudah-rilis',
        'published_at' => now()->subMinute(),
    ]);

    $this->getJson('/api/v1/case-studies')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', 'case-study-sudah-rilis');

    $this->getJson('/api/v1/case-studies/'.$published->slug)
        ->assertOk()
        ->assertJsonPath('data.slug', 'case-study-sudah-rilis');
});

test('soft deleted case studies do not appear in list and return 404 in detail', function () {
    $caseStudy = CaseStudy::factory()->published()->create([
        'slug' => 'case-study-terhapus',
    ]);

    $caseStudy->delete();

    $this->getJson('/api/v1/case-studies')
        ->assertOk()
        ->assertJsonCount(0, 'data');

    $this->getJson('/api/v1/case-studies/'.$caseStudy->slug)
        ->assertNotFound();
});

test('search filter by case study title returns matching published case studies', function () {
    CaseStudy::factory()->published()->create([
        'title' => 'Transformasi Digital Perusahaan',
    ]);

    CaseStudy::factory()->published()->create([
        'title' => 'Optimalisasi Sistem Keuangan',
    ]);

    $this->getJson('/api/v1/case-studies?search=Transformasi')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Transformasi Digital Perusahaan');
});

test('filter case studies by industry slug', function () {
    $industryTech = Industry::factory()->create([
        'name' => 'Teknologi Enterprise',
        'slug' => 'teknologi-enterprise',
    ]);

    $industryFinance = Industry::factory()->create([
        'name' => 'Keuangan & Investasi',
        'slug' => 'keuangan-investasi',
    ]);

    CaseStudy::factory()->published()->create([
        'industry_id' => $industryTech->id,
        'title' => 'Implementasi Sistem Teknologi',
    ]);

    CaseStudy::factory()->published()->create([
        'industry_id' => $industryFinance->id,
        'title' => 'Digitalisasi Layanan Keuangan',
    ]);

    $this->getJson('/api/v1/case-studies?industry=teknologi-enterprise')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Implementasi Sistem Teknologi')
        ->assertJsonPath('data.0.industry.slug', 'teknologi-enterprise');
});

test('sorting case studies by latest and oldest publication date', function () {
    CaseStudy::factory()->published()->create([
        'title' => 'Case Study Lama',
        'published_at' => now()->subDays(10),
    ]);

    CaseStudy::factory()->published()->create([
        'title' => 'Case Study Terbaru',
        'published_at' => now()->subHour(),
    ]);

    $this->getJson('/api/v1/case-studies?sort=latest')
        ->assertOk()
        ->assertJsonPath('data.0.title', 'Case Study Terbaru')
        ->assertJsonPath('data.1.title', 'Case Study Lama');

    $this->getJson('/api/v1/case-studies?sort=oldest')
        ->assertOk()
        ->assertJsonPath('data.0.title', 'Case Study Lama')
        ->assertJsonPath('data.1.title', 'Case Study Terbaru');
});

test('pagination returns expected items and metadata', function () {
    CaseStudy::factory()->count(15)->published()->create([
        'published_at' => now()->subDay(),
    ]);

    $this->getJson('/api/v1/case-studies?per_page=5&page=2')
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('meta.per_page', 5)
        ->assertJsonPath('meta.total', 15)
        ->assertJsonPath('meta.last_page', 3);
});

test('per_page parameter is validated with maximum 50', function () {
    $this->getJson('/api/v1/case-studies?per_page=51')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['per_page']);
});

test('invalid sorting parameter returns validation error', function () {
    $this->getJson('/api/v1/case-studies?sort=invalid')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['sort']);
});

test('case study detail uses title and excerpt as SEO fallback', function () {
    $caseStudy = CaseStudy::factory()->published()->create([
        'title' => 'Studi Kasus Transformasi Bisnis',
        'slug' => 'studi-kasus-transformasi-bisnis',
        'excerpt' => 'Transformasi proses bisnis melalui teknologi.',
        'seo_title' => null,
        'seo_description' => null,
    ]);

    $this->getJson('/api/v1/case-studies/'.$caseStudy->slug)
        ->assertOk()
        ->assertJsonPath('data.seo_title', 'Studi Kasus Transformasi Bisnis')
        ->assertJsonPath(
            'data.seo_description',
            'Transformasi proses bisnis melalui teknologi.'
        );
});
