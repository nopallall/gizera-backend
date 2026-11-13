<?php

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public articles list returns successful paginated response', function () {
    $category = Category::factory()->create(['name' => 'Inovasi Digital', 'slug' => 'inovasi-digital']);

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Implementasi Arsitektur Modern',
        'slug' => 'implementasi-arsitektur-modern',
        'published_at' => now()->subDay(),
    ]);

    $response = $this->getJson('/api/v1/articles');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Articles retrieved successfully',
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
                    'author_name',
                    'thumbnail',
                    'published_at',
                    'category' => [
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
        ]);
});

test('public article detail returns article by slug with full data', function () {
    $category = Category::factory()->create(['name' => 'Cloud', 'slug' => 'cloud']);

    $article = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Panduan Cloud Native',
        'slug' => 'panduan-cloud-native',
        'content' => '<p>Konten mendalam cloud native.</p>',
        'seo_title' => 'Panduan Cloud Native Gizera',
        'seo_description' => 'Pelajari cloud native bersama Tim Gizera.',
        'published_at' => now()->subHours(2),
    ]);

    $response = $this->getJson('/api/v1/articles/'.$article->slug);

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Article retrieved successfully',
            'data' => [
                'id' => $article->id,
                'title' => 'Panduan Cloud Native',
                'slug' => 'panduan-cloud-native',
                'content' => '<p>Konten mendalam cloud native.</p>',
                'seo_title' => 'Panduan Cloud Native Gizera',
                'seo_description' => 'Pelajari cloud native bersama Tim Gizera.',
                'category' => [
                    'id' => $category->id,
                    'name' => 'Cloud',
                    'slug' => 'cloud',
                ],
            ],
        ]);
});

test('public article detail returns 404 when slug not found', function () {
    $response = $this->getJson('/api/v1/articles/slug-tidak-terdaftar-sama-sekali');

    $response->assertStatus(404)
        ->assertJson([
            'success' => false,
            'message' => 'Article not found',
        ]);
});

test('draft articles do not appear in list and cannot be accessed via detail endpoint', function () {
    $category = Category::factory()->create();

    $draft = Article::factory()->create([
        'category_id' => $category->id,
        'status' => 'draft',
        'slug' => 'artikel-masih-draft',
    ]);

    $listResponse = $this->getJson('/api/v1/articles');
    $listResponse->assertOk()
        ->assertJsonCount(0, 'data');

    $detailResponse = $this->getJson('/api/v1/articles/'.$draft->slug);
    $detailResponse->assertStatus(404);
});

test('scheduled articles whose publication date is in the future do not appear', function () {
    $category = Category::factory()->create();

    $scheduled = Article::factory()->scheduled()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-terjadwal-masa-depan',
        'published_at' => now()->addDays(2),
    ]);

    $listResponse = $this->getJson('/api/v1/articles');
    $listResponse->assertOk()
        ->assertJsonCount(0, 'data');

    $detailResponse = $this->getJson('/api/v1/articles/'.$scheduled->slug);
    $detailResponse->assertStatus(404);
});

test('published articles whose publication date is reached appear in list and detail', function () {
    $category = Category::factory()->create();

    $published = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-sudah-rilis',
        'published_at' => now()->subMinute(),
    ]);

    $listResponse = $this->getJson('/api/v1/articles');
    $listResponse->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', 'artikel-sudah-rilis');

    $detailResponse = $this->getJson('/api/v1/articles/'.$published->slug);
    $detailResponse->assertOk()
        ->assertJsonPath('data.slug', 'artikel-sudah-rilis');
});

test('archived articles do not appear in list and return 404 in detail', function () {
    $category = Category::factory()->create();

    $archived = Article::factory()->archived()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-diarsipkan-lama',
    ]);

    $listResponse = $this->getJson('/api/v1/articles');
    $listResponse->assertOk()
        ->assertJsonCount(0, 'data');

    $detailResponse = $this->getJson('/api/v1/articles/'.$archived->slug);
    $detailResponse->assertStatus(404);
});

test('soft-deleted articles do not appear in list and return 404 in detail', function () {
    $category = Category::factory()->create();

    $article = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-terhapus-lunak',
        'published_at' => now()->subDay(),
    ]);

    $article->delete();

    $listResponse = $this->getJson('/api/v1/articles');
    $listResponse->assertOk()
        ->assertJsonCount(0, 'data');

    $detailResponse = $this->getJson('/api/v1/articles/artikel-terhapus-lunak');
    $detailResponse->assertStatus(404);
});

test('search filter by article title returns matching published articles', function () {
    $category = Category::factory()->create();

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Kecerdasan Buatan dalam Industri Kesehatan',
        'published_at' => now()->subHour(),
    ]);

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Strategi Manajemen Keuangan Startup',
        'published_at' => now()->subHours(2),
    ]);

    $response = $this->getJson('/api/v1/articles?search=Kecerdasan');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Kecerdasan Buatan dalam Industri Kesehatan');
});

test('filter articles by category slug or name', function () {
    $categoryAi = Category::factory()->create(['name' => 'Kecerdasan Buatan', 'slug' => 'kecerdasan-buatan']);
    $categoryDesign = Category::factory()->create(['name' => 'Desain Grafis', 'slug' => 'desain-grafis']);

    Article::factory()->published()->create([
        'category_id' => $categoryAi->id,
        'title' => 'Artikel AI',
        'published_at' => now()->subHour(),
    ]);

    Article::factory()->published()->create([
        'category_id' => $categoryDesign->id,
        'title' => 'Artikel Desain',
        'published_at' => now()->subHours(2),
    ]);

    $response = $this->getJson('/api/v1/articles?category=kecerdasan-buatan');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Artikel AI');
});

test('sorting articles by latest and oldest publication date', function () {
    $category = Category::factory()->create();

    $older = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Artikel Lawas',
        'published_at' => now()->subDays(10),
    ]);

    $newer = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Artikel Terbaru',
        'published_at' => now()->subHour(),
    ]);

    // Latest (default)
    $responseLatest = $this->getJson('/api/v1/articles?sort=latest');
    $responseLatest->assertOk()
        ->assertJsonPath('data.0.title', 'Artikel Terbaru')
        ->assertJsonPath('data.1.title', 'Artikel Lawas');

    // Oldest
    $responseOldest = $this->getJson('/api/v1/articles?sort=oldest');
    $responseOldest->assertOk()
        ->assertJsonPath('data.0.title', 'Artikel Lawas')
        ->assertJsonPath('data.1.title', 'Artikel Terbaru');
});

test('pagination returns expected items per page and meta info', function () {
    $category = Category::factory()->create();

    Article::factory()->count(15)->published()->create([
        'category_id' => $category->id,
        'published_at' => now()->subDay(),
    ]);

    $response = $this->getJson('/api/v1/articles?per_page=5&page=2');

    $response->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('meta.per_page', 5)
        ->assertJsonPath('meta.total', 15)
        ->assertJsonPath('meta.last_page', 3);
});

test('per_page parameter is validated with maximum 50', function () {
    $response = $this->getJson('/api/v1/articles?per_page=51');

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['per_page']);
});

test('invalid sorting parameter returns validation error', function () {
    $response = $this->getJson('/api/v1/articles?sort=unsupported_column');

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['sort']);
});

test('view count increases on the first article visit', function () {
    $article = Article::factory()->published()->create([
        'views' => 0,
    ]);

    $this->withHeaders([
        'User-Agent' => 'TestBrowser/1.0',
    ])->getJson('/api/v1/articles/'.$article->slug)
        ->assertOk();

    expect($article->fresh()->views)->toBe(1);
});

test('repeated visits from the same visitor do not increase views within 24 hours', function () {
    $article = Article::factory()->published()->create([
        'views' => 0,
    ]);

    $headers = [
        'User-Agent' => 'TestBrowser/1.0',
    ];

    $this->withHeaders($headers)
        ->getJson('/api/v1/articles/'.$article->slug)
        ->assertOk();

    $this->withHeaders($headers)
        ->getJson('/api/v1/articles/'.$article->slug)
        ->assertOk();

    expect($article->fresh()->views)->toBe(1);
});

test('different visitors can increase article views separately', function () {
    $article = Article::factory()->published()->create([
        'views' => 0,
    ]);

    $this->withHeaders([
        'User-Agent' => 'Browser-One/1.0',
    ])->getJson('/api/v1/articles/'.$article->slug)
        ->assertOk();

    $this->withHeaders([
        'User-Agent' => 'Browser-Two/1.0',
    ])->getJson('/api/v1/articles/'.$article->slug)
        ->assertOk();

    expect($article->fresh()->views)->toBe(2);
});

test('popular articles are ordered by views descending', function () {
    $category = Category::factory()->create();

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Artikel Kurang Populer',
        'slug' => 'artikel-kurang-populer',
        'views' => 10,
    ]);

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Artikel Paling Populer',
        'slug' => 'artikel-paling-populer',
        'views' => 100,
    ]);

    $this->getJson('/api/v1/articles/popular')
        ->assertOk()
        ->assertJsonPath('data.0.title', 'Artikel Paling Populer')
        ->assertJsonPath('data.0.views', 100)
        ->assertJsonPath('data.1.title', 'Artikel Kurang Populer');
});

test('popular articles only returns published articles and limits results to five', function () {
    $category = Category::factory()->create();

    Article::factory()->count(7)->published()->create([
        'category_id' => $category->id,
        'views' => 50,
    ]);

    Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Artikel Draft Populer',
        'slug' => 'artikel-draft-populer',
        'status' => 'draft',
        'views' => 1000,
    ]);

    $this->getJson('/api/v1/articles/popular')
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonMissing([
            'title' => 'Artikel Draft Populer',
        ]);
});

test('related articles only returns published articles from the same category', function () {
    $category = Category::factory()->create();
    $otherCategory = Category::factory()->create();

    $currentArticle = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-utama',
    ]);

    Article::factory()->count(6)->published()->create([
        'category_id' => $category->id,
    ]);

    Article::factory()->published()->create([
        'category_id' => $otherCategory->id,
        'slug' => 'artikel-kategori-lain',
    ]);

    Article::factory()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-draft-terkait',
        'status' => 'draft',
    ]);

    $this->getJson('/api/v1/articles/'.$currentArticle->slug.'/related')
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonMissing([
            'slug' => 'artikel-utama',
        ])
        ->assertJsonMissing([
            'slug' => 'artikel-kategori-lain',
        ])
        ->assertJsonMissing([
            'slug' => 'artikel-draft-terkait',
        ]);
});

test('related articles returns 404 when source article does not exist', function () {
    $this->getJson('/api/v1/articles/slug-tidak-ada/related')
        ->assertNotFound()
        ->assertJson([
            'success' => false,
            'message' => 'Article not found',
        ]);
});

test('article detail uses title and excerpt as SEO fallback when SEO fields are empty', function () {
    $article = Article::factory()->published()->create([
        'title' => 'Panduan Teknologi Digital',
        'slug' => 'panduan-teknologi-digital',
        'excerpt' => 'Panduan lengkap memahami teknologi digital.',
        'seo_title' => null,
        'seo_description' => null,
    ]);

    $this->getJson('/api/v1/articles/'.$article->slug)
        ->assertOk()
        ->assertJsonPath('data.seo_title', 'Panduan Teknologi Digital')
        ->assertJsonPath(
            'data.seo_description',
            'Panduan lengkap memahami teknologi digital.'
        );
});
