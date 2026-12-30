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
            'message' => 'Artikel tidak ditemukan.',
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
            'message' => 'Artikel tidak ditemukan.',
        ]);
});

test('related articles excludes scheduled and soft-deleted articles and orders by newest published_at', function () {
    $category = Category::factory()->create();

    $current = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-sumber',
        'published_at' => now()->subDays(5),
    ]);

    $older = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-terkait-lama',
        'published_at' => now()->subDays(3),
    ]);

    $newer = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-terkait-baru',
        'published_at' => now()->subHour(),
    ]);

    Article::factory()->scheduled()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-terjadwal',
        'published_at' => now()->addDays(2),
    ]);

    $softDeleted = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-terhapus',
        'published_at' => now()->subMinutes(10),
    ]);
    $softDeleted->delete();

    $response = $this->getJson('/api/v1/articles/'.$current->slug.'/related')
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Related articles retrieved successfully',
        ])
        ->assertJsonCount(2, 'data')
        ->assertJsonMissingPath('data.0.content');

    expect(collect($response->json('data'))->pluck('slug')->all())
        ->toBe([$newer->slug, $older->slug]);
});

test('related articles returns empty data array when no related articles exist', function () {
    $categoryA = Category::factory()->create();
    $categoryB = Category::factory()->create();

    $current = Article::factory()->published()->create([
        'category_id' => $categoryA->id,
        'slug' => 'artikel-tunggal',
    ]);

    Article::factory()->published()->create([
        'category_id' => $categoryB->id,
        'slug' => 'artikel-kategori-berbeda',
    ]);

    $this->getJson('/api/v1/articles/'.$current->slug.'/related')
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Related articles retrieved successfully',
            'data' => [],
        ])
        ->assertJsonCount(0, 'data');
});

test('related articles returns 404 when source article is unpublished or soft-deleted', function (string $state) {
    $category = Category::factory()->create();

    $article = match ($state) {
        'draft' => Article::factory()->create([
            'category_id' => $category->id,
            'status' => 'draft',
            'slug' => 'sumber-draft',
        ]),
        'scheduled' => Article::factory()->scheduled()->create([
            'category_id' => $category->id,
            'slug' => 'sumber-scheduled',
            'published_at' => now()->addDays(2),
        ]),
        'deleted' => tap(Article::factory()->published()->create([
            'category_id' => $category->id,
            'slug' => 'sumber-deleted',
        ]))->delete(),
    };

    $this->getJson('/api/v1/articles/'.$article->slug.'/related')
        ->assertNotFound()
        ->assertJson([
            'success' => false,
            'message' => 'Artikel tidak ditemukan.',
        ]);
})->with([
    'draft' => ['draft'],
    'scheduled' => ['scheduled'],
    'soft-deleted' => ['deleted'],
]);

test('related articles respects configurable limit parameter', function () {
    $category = Category::factory()->create();

    $current = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'artikel-utama-limit',
        'published_at' => now()->subDays(10),
    ]);

    $newest = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'terkait-1',
        'published_at' => now()->subHour(),
    ]);

    $secondNewest = Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'terkait-2',
        'published_at' => now()->subHours(2),
    ]);

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'slug' => 'terkait-3',
        'published_at' => now()->subHours(3),
    ]);

    $response = $this->getJson('/api/v1/articles/'.$current->slug.'/related?limit=2')
        ->assertOk()
        ->assertJsonCount(2, 'data');

    expect(collect($response->json('data'))->pluck('slug')->all())
        ->toBe([$newest->slug, $secondNewest->slug]);
});

test('related articles validates limit parameter', function (string $query) {
    $article = Article::factory()->published()->create();

    $this->getJson('/api/v1/articles/'.$article->slug.'/related'.$query)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['limit']);
})->with([
    'zero limit' => ['?limit=0'],
    'exceeds max 20' => ['?limit=21'],
    'non integer' => ['?limit=abc'],
]);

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

test('search matches exact title, partial title, excerpt, and article content case-insensitively', function () {
    $category = Category::factory()->create();

    $exactTitle = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Transformasi Digital',
        'excerpt' => 'Ringkasan umum perusahaan.',
        'content' => '<p>Pembahasan umum mengenai operasional.</p>',
        'published_at' => now()->subDays(4),
    ]);

    $partialTitle = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Strategi Transformasi Digital Modern',
        'excerpt' => 'Ringkasan umum lainnya.',
        'content' => '<p>Pembahasan lainnya.</p>',
        'published_at' => now()->subDays(3),
    ]);

    $excerptMatch = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Inovasi Bisnis 2026',
        'excerpt' => 'Panduan transformasi digital untuk UKM.',
        'content' => '<p>Konten operasional bisnis.</p>',
        'published_at' => now()->subDays(2),
    ]);

    $contentMatch = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Arsitektur Cloud Perusahaan',
        'excerpt' => 'Membangun infrastruktur yang tangguh.',
        'content' => '<p>Penerapan transformasi digital membutuhkan kesiapan infrastruktur.</p>',
        'published_at' => now()->subDay(),
    ]);

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Artikel Tidak Relevan',
        'excerpt' => 'Topik kuliner nusantara.',
        'content' => '<p>Resep masakan tradisional.</p>',
        'published_at' => now()->subHour(),
    ]);

    $response = $this->getJson('/api/v1/articles?search=transformasi%20digital')
        ->assertOk()
        ->assertJsonCount(4, 'data')
        ->assertJsonMissingPath('data.0.content');

    expect(collect($response->json('data'))->pluck('id')->all())
        ->toBe([$exactTitle->id, $partialTitle->id, $excerptMatch->id, $contentMatch->id]);
});

test('search orders equal relevance tier by publication date', function () {
    $category = Category::factory()->create();

    $olderPartial = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Panduan Kubernetes Lama',
        'published_at' => now()->subDays(5),
    ]);

    $newerPartial = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Panduan Kubernetes Baru',
        'published_at' => now()->subHour(),
    ]);

    $latestResponse = $this->getJson('/api/v1/articles?search=kubernetes&sort=latest')
        ->assertOk();

    expect(collect($latestResponse->json('data'))->pluck('id')->all())
        ->toBe([$newerPartial->id, $olderPartial->id]);

    $oldestResponse = $this->getJson('/api/v1/articles?search=kubernetes&sort=oldest')
        ->assertOk();

    expect(collect($oldestResponse->json('data'))->pluck('id')->all())
        ->toBe([$olderPartial->id, $newerPartial->id]);
});

test('search generates contextual excerpt from matching content and sanitizes HTML without mutating stored data', function () {
    $category = Category::factory()->create();
    $longIntro = str_repeat('Kalimat pembuka tentang operasional bisnis dan tata kelola perusahaan. ', 5);
    $matchingBody = '<p>'.$longIntro.'</p><h2>Implementasi</h2><p>Penerapan <strong>mikroservis</strong>&nbsp;&amp;&nbsp;<em>kontainer</em> meningkatkan skalabilitas sistem.</p>';

    $article = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Arsitektur Sistem Modern',
        'excerpt' => 'Ringkasan singkat mengenai arsitektur.',
        'content' => $matchingBody,
    ]);
    $originalContent = $article->content;

    $response = $this->getJson('/api/v1/articles?search=mikroservis')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $returnedExcerpt = $response->json('data.0.excerpt');

    expect($returnedExcerpt)
        ->toContain('mikroservis')
        ->toContain('kontainer')
        ->not->toContain('<p>')
        ->not->toContain('<strong>')
        ->not->toContain('<h2>')
        ->not->toContain('&nbsp;')
        ->not->toContain('  ');

    expect(mb_strlen($returnedExcerpt))->toBeLessThanOrEqual(170);

    // Original stored excerpt and content remain untouched
    $fresh = $article->fresh();
    expect($fresh->excerpt)->toBe('Ringkasan singkat mengenai arsitektur.')
        ->and($fresh->content)->toBe($originalContent);
});

test('search contextual excerpt falls back to stored excerpt or sanitized content preview when match is only in title', function () {
    $category = Category::factory()->create();

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Fintech Masa Depan',
        'excerpt' => 'Ringkasan tersimpan untuk pembaca.',
        'content' => '<p>Konten artikel tidak menyebut kata kunci tersebut.</p>',
        'published_at' => now()->subHour(),
    ]);

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Ekosistem Fintech Nasional',
        'excerpt' => null,
        'content' => '<p>Pembahasan awal mengenai <strong>ekosistem</strong> pembayaran modern.</p>',
        'published_at' => now()->subDays(2),
    ]);

    $response = $this->getJson('/api/v1/articles?search=Fintech')
        ->assertOk()
        ->assertJsonCount(2, 'data');

    expect($response->json('data.0.excerpt'))->toBe('Ringkasan tersimpan untuk pembaca.')
        ->and($response->json('data.1.excerpt'))->toBe('Pembahasan awal mengenai ekosistem pembayaran modern.');
});

test('search returns empty data array when no articles match', function () {
    Article::factory()->published()->create([
        'title' => 'Panduan Laravel',
        'excerpt' => 'Ringkasan Laravel.',
        'content' => '<p>Konten Laravel.</p>',
    ]);

    $this->getJson('/api/v1/articles?search=kata-kunci-tidak-ada-sama-sekali')
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Articles retrieved successfully',
            'data' => [],
            'meta' => [
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => 10,
                'total' => 0,
            ],
        ]);
});

test('search handles special characters safely without treating SQL wildcards as match-all', function () {
    $category = Category::factory()->create();

    $matching = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Pertumbuhan 100% Digital',
        'excerpt' => 'Laporan capaian 100% tahun ini.',
        'content' => '<p>Target tercapai 100% pada kuartal keempat.</p>',
    ]);

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Pertumbuhan 50 Persen',
        'excerpt' => 'Laporan capaian biasa.',
        'content' => '<p>Tidak ada simbol persen.</p>',
    ]);

    $this->getJson('/api/v1/articles?search='.urlencode('100%'))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $matching->id);
});

test('search combines with category filtering and pagination', function () {
    $tech = Category::factory()->create(['name' => 'Teknologi', 'slug' => 'teknologi']);
    $finance = Category::factory()->create(['name' => 'Keuangan', 'slug' => 'keuangan']);

    Article::factory()->count(3)->published()->create([
        'category_id' => $tech->id,
        'title' => 'Otomatisasi Proses Bisnis',
        'published_at' => now()->subDay(),
    ]);

    Article::factory()->published()->create([
        'category_id' => $finance->id,
        'title' => 'Otomatisasi Laporan Keuangan',
        'published_at' => now()->subDay(),
    ]);

    $response = $this->getJson('/api/v1/articles?search=Otomatisasi&category=teknologi&per_page=2&page=2')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('meta.per_page', 2)
        ->assertJsonPath('meta.total', 3)
        ->assertJsonPath('meta.last_page', 2);

    expect($response->json('data.0.category.slug'))->toBe('teknologi');
});

test('search excludes draft, scheduled, archived, and soft-deleted articles', function () {
    $category = Category::factory()->create();

    $published = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Strategi Keamanan Siber Publik',
    ]);

    Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Strategi Keamanan Siber Draft',
        'status' => 'draft',
    ]);

    Article::factory()->scheduled()->create([
        'category_id' => $category->id,
        'title' => 'Strategi Keamanan Siber Terjadwal',
        'published_at' => now()->addDays(2),
    ]);

    Article::factory()->archived()->create([
        'category_id' => $category->id,
        'title' => 'Strategi Keamanan Siber Arsip',
    ]);

    $deleted = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Strategi Keamanan Siber Terhapus',
    ]);
    $deleted->delete();

    $this->getJson('/api/v1/articles?search=Keamanan%20Siber')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $published->id);
});

test('whitespace-only search preserves standard article listing and stored excerpt', function () {
    $article = Article::factory()->published()->create([
        'title' => 'Artikel Standar',
        'excerpt' => 'Excerpt asli artikel.',
        'content' => '<p>Konten panjang artikel standar.</p>',
    ]);

    $this->getJson('/api/v1/articles?search=%20%20%20')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $article->id)
        ->assertJsonPath('data.0.excerpt', 'Excerpt asli artikel.');
});
