<?php

use App\Models\CaseStudy;
use App\Models\Industry;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public portfolios list returns successful paginated response', function () {
    $portfolio = CaseStudy::factory()->published()->create();

    $response = $this->getJson('/api/v1/portfolios');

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
        ->assertJsonPath('data.0.id', $portfolio->id);
});

test('public portfolios list filters by industry slug', function () {
    $industryTech = Industry::factory()->create([
        'name' => 'Teknologi Enterprise',
        'slug' => 'technology',
    ]);

    $industryFinance = Industry::factory()->create([
        'name' => 'Keuangan & Investasi',
        'slug' => 'finance',
    ]);

    CaseStudy::factory()->published()->create([
        'industry_id' => $industryTech->id,
        'title' => 'Platform Cloud Enterprise',
    ]);

    CaseStudy::factory()->published()->create([
        'industry_id' => $industryFinance->id,
        'title' => 'Sistem Core Banking',
    ]);

    $this->getJson('/api/v1/portfolios?industry=technology')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Platform Cloud Enterprise')
        ->assertJsonPath('data.0.industry.slug', 'technology');
});

test('public portfolios list supports limit query parameter and combines with industry', function () {
    $industryTech = Industry::factory()->create([
        'name' => 'Technology',
        'slug' => 'technology',
    ]);

    $industryOther = Industry::factory()->create([
        'name' => 'Logistics',
        'slug' => 'logistics',
    ]);

    CaseStudy::factory()->count(8)->published()->create([
        'industry_id' => $industryTech->id,
    ]);

    CaseStudy::factory()->count(3)->published()->create([
        'industry_id' => $industryOther->id,
    ]);

    $this->getJson('/api/v1/portfolios?limit=6')
        ->assertOk()
        ->assertJsonCount(6, 'data')
        ->assertJsonPath('meta.per_page', 6)
        ->assertJsonPath('meta.total', 11);

    $this->getJson('/api/v1/portfolios?industry=technology&limit=4')
        ->assertOk()
        ->assertJsonCount(4, 'data')
        ->assertJsonPath('meta.per_page', 4)
        ->assertJsonPath('meta.total', 8);
});

test('public portfolios list validates limit parameter', function (string $query) {
    $this->getJson('/api/v1/portfolios'.$query)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['limit']);
})->with([
    'zero limit' => ['?limit=0'],
    'negative limit' => ['?limit=-5'],
    'exceeds max 50' => ['?limit=51'],
    'non integer' => ['?limit=abc'],
]);

test('public portfolio detail returns full data by slug', function () {
    $industry = Industry::factory()->create([
        'name' => 'Teknologi Enterprise',
        'slug' => 'technology',
    ]);

    $portfolio = CaseStudy::factory()->published()->create([
        'industry_id' => $industry->id,
        'title' => 'Transformasi Sistem Logistik',
        'slug' => 'transformasi-sistem-logistik',
        'challenge' => '<p>Tantangan logistik.</p>',
        'approach' => '<p>Pendekatan digital.</p>',
        'outcome' => '<p>Efisiensi meningkat.</p>',
        'metrics' => [
            ['value' => '60%', 'label' => 'Efisiensi operasional'],
            ['value' => '99.9%', 'label' => 'Uptime'],
            ['value' => '3x', 'label' => 'Kecepatan proses'],
        ],
        'quote' => [
            'text' => 'Solusi sangat berdampak.',
            'name' => 'Budi Santoso',
            'position' => 'COO, PT Logistik',
        ],
        'seo_title' => 'Transformasi Sistem Logistik — Gizera',
        'seo_description' => 'Portofolio transformasi logistik.',
    ]);

    $this->getJson('/api/v1/portfolios/'.$portfolio->slug)
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Case study retrieved successfully',
            'data' => [
                'id' => $portfolio->id,
                'title' => 'Transformasi Sistem Logistik',
                'slug' => 'transformasi-sistem-logistik',
                'challenge' => '<p>Tantangan logistik.</p>',
                'approach' => '<p>Pendekatan digital.</p>',
                'outcome' => '<p>Efisiensi meningkat.</p>',
                'seo_title' => 'Transformasi Sistem Logistik — Gizera',
                'seo_description' => 'Portofolio transformasi logistik.',
                'industry' => [
                    'id' => $industry->id,
                    'name' => 'Teknologi Enterprise',
                    'slug' => 'technology',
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

test('public portfolio detail returns 404 when slug does not exist', function () {
    $this->getJson('/api/v1/portfolios/slug-tidak-terdaftar')
        ->assertNotFound()
        ->assertJson([
            'success' => false,
            'message' => 'Studi kasus tidak ditemukan.',
        ]);
});

test('unpublished portfolios do not appear in list, detail, or related endpoints', function () {
    $industry = Industry::factory()->create();

    $published = CaseStudy::factory()->published()->create([
        'industry_id' => $industry->id,
        'slug' => 'portfolio-terbit',
    ]);

    $draft = CaseStudy::factory()->create([
        'industry_id' => $industry->id,
        'status' => 'draft',
        'slug' => 'portfolio-draft',
    ]);

    $scheduled = CaseStudy::factory()->scheduled()->create([
        'industry_id' => $industry->id,
        'slug' => 'portfolio-terjadwal',
    ]);

    $softDeleted = CaseStudy::factory()->published()->create([
        'industry_id' => $industry->id,
        'slug' => 'portfolio-terhapus',
    ]);
    $softDeleted->delete();

    $this->getJson('/api/v1/portfolios')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', 'portfolio-terbit');

    $this->getJson('/api/v1/portfolios/'.$draft->slug)->assertNotFound();
    $this->getJson('/api/v1/portfolios/'.$scheduled->slug)->assertNotFound();
    $this->getJson('/api/v1/portfolios/'.$softDeleted->slug)->assertNotFound();

    $this->getJson('/api/v1/portfolios/'.$published->slug.'/related')
        ->assertOk()
        ->assertJsonCount(0, 'data');
});

test('related portfolios returns same industry items excluding target slug and respects limit', function () {
    $industryA = Industry::factory()->create(['slug' => 'industry-a']);
    $industryB = Industry::factory()->create(['slug' => 'industry-b']);

    $target = CaseStudy::factory()->published()->create([
        'industry_id' => $industryA->id,
        'slug' => 'target-portfolio',
        'published_at' => now()->subDays(5),
    ]);

    $related1 = CaseStudy::factory()->published()->create([
        'industry_id' => $industryA->id,
        'slug' => 'related-1',
        'published_at' => now()->subDay(),
    ]);

    $related2 = CaseStudy::factory()->published()->create([
        'industry_id' => $industryA->id,
        'slug' => 'related-2',
        'published_at' => now()->subDays(2),
    ]);

    $related3 = CaseStudy::factory()->published()->create([
        'industry_id' => $industryA->id,
        'slug' => 'related-3',
        'published_at' => now()->subDays(3),
    ]);

    CaseStudy::factory()->published()->create([
        'industry_id' => $industryB->id,
        'slug' => 'different-industry',
        'published_at' => now(),
    ]);

    $response = $this->getJson('/api/v1/portfolios/'.$target->slug.'/related?limit=2')
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Related case studies retrieved successfully',
        ])
        ->assertJsonCount(2, 'data');

    $returnedSlugs = collect($response->json('data'))->pluck('slug')->all();

    expect($returnedSlugs)
        ->toBe([$related1->slug, $related2->slug])
        ->not->toContain($target->slug)
        ->not->toContain($related3->slug);
});

test('related portfolios returns 404 when target slug does not exist', function () {
    $this->getJson('/api/v1/portfolios/tidak-ada/related')
        ->assertNotFound()
        ->assertJson([
            'success' => false,
            'message' => 'Studi kasus tidak ditemukan.',
        ]);
});

test('related portfolios validates limit parameter', function (string $query) {
    $portfolio = CaseStudy::factory()->published()->create();

    $this->getJson('/api/v1/portfolios/'.$portfolio->slug.'/related'.$query)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['limit']);
})->with([
    'zero limit' => ['?limit=0'],
    'exceeds max 20' => ['?limit=21'],
    'non integer' => ['?limit=abc'],
]);

test('legacy case-studies endpoints remain backward compatible with portfolios endpoints', function () {
    $industry = Industry::factory()->create(['slug' => 'technology']);

    $main = CaseStudy::factory()->published()->create([
        'industry_id' => $industry->id,
        'slug' => 'proyek-utama',
        'published_at' => now()->subDay(),
    ]);

    CaseStudy::factory()->published()->create([
        'industry_id' => $industry->id,
        'slug' => 'proyek-terkait',
        'published_at' => now()->subDays(2),
    ]);

    $portfolioList = $this->getJson('/api/v1/portfolios?industry=technology&limit=5')->assertOk();
    $legacyList = $this->getJson('/api/v1/case-studies?industry=technology&limit=5')->assertOk();
    expect($legacyList->json())->toBe($portfolioList->json());

    $portfolioDetail = $this->getJson('/api/v1/portfolios/'.$main->slug)->assertOk();
    $legacyDetail = $this->getJson('/api/v1/case-studies/'.$main->slug)->assertOk();
    expect($legacyDetail->json())->toBe($portfolioDetail->json());

    $portfolioRelated = $this->getJson('/api/v1/portfolios/'.$main->slug.'/related?limit=2')->assertOk();
    $legacyRelated = $this->getJson('/api/v1/case-studies/'.$main->slug.'/related?limit=2')->assertOk();
    expect($legacyRelated->json())->toBe($portfolioRelated->json());
});
