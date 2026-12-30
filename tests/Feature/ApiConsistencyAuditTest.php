<?php

use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Industry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

test('case study and portfolio search escapes SQL LIKE wildcards and normalizes whitespace', function (string $endpoint) {
    $industry = Industry::factory()->create();

    CaseStudy::factory()->create([
        'industry_id' => $industry->id,
        'title' => 'Transformasi Cloud Enterprise',
        'slug' => 'transformasi-cloud-enterprise',
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    CaseStudy::factory()->create([
        'industry_id' => $industry->id,
        'title' => 'Target 100% Efisiensi Operasional',
        'slug' => 'target-100-efisiensi',
        'status' => 'published',
        'published_at' => now()->subDays(2),
    ]);

    $this->getJson("{$endpoint}?search=%25")
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.slug', 'target-100-efisiensi');

    $this->getJson("{$endpoint}?search=___")
        ->assertOk()
        ->assertJsonPath('meta.total', 0)
        ->assertJsonCount(0, 'data');

    $this->getJson("{$endpoint}?search=".urlencode('  transformasi   cloud  '))
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.slug', 'transformasi-cloud-enterprise');
})->with([
    'case-studies' => ['/api/v1/case-studies'],
    'portfolios' => ['/api/v1/portfolios'],
]);

test('article popular and related endpoints do not apply search excerpt generation', function () {
    $category = Category::factory()->create();

    $target = Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Artikel Utama',
        'slug' => 'artikel-utama',
        'excerpt' => 'Ringkasan asli artikel utama.',
        'content' => '<p>Konten panjang dengan kata kunci rahasia di tengah paragraf.</p>',
        'status' => 'published',
        'published_at' => now()->subDay(),
        'views' => 100,
    ]);

    Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Artikel Terkait',
        'slug' => 'artikel-terkait',
        'excerpt' => 'Ringkasan asli artikel terkait.',
        'content' => '<p>Konten artikel terkait dengan kata kunci rahasia juga.</p>',
        'status' => 'published',
        'published_at' => now()->subDays(2),
        'views' => 50,
    ]);

    $this->getJson('/api/v1/articles/popular?search=rahasia')
        ->assertOk()
        ->assertJsonPath('data.0.excerpt', 'Ringkasan asli artikel utama.');

    $this->getJson("/api/v1/articles/{$target->slug}/related?search=rahasia")
        ->assertOk()
        ->assertJsonPath('data.0.excerpt', 'Ringkasan asli artikel terkait.');
});

test('unauthenticated api user request returns standardized 401 envelope', function () {
    $this->getJson('/api/user')
        ->assertUnauthorized()
        ->assertExactJson([
            'success' => false,
            'message' => 'Tidak terautentikasi.',
        ]);
});

test('unexpected server error on api route returns sanitized 500 envelope when debug is disabled', function () {
    config(['app.debug' => false]);

    Route::get('/api/v1/_test-500-audit', function (): void {
        throw new RuntimeException('Sensitive database password leak');
    });

    $this->getJson('/api/v1/_test-500-audit')
        ->assertStatus(500)
        ->assertExactJson([
            'success' => false,
            'message' => 'Terjadi kesalahan pada server.',
        ])
        ->assertJsonMissingPath('exception')
        ->assertJsonMissingPath('trace');
});
