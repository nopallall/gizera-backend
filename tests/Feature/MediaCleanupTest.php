<?php

use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\Client;
use App\Models\Service;
use App\Models\Testimonial;
use App\Support\MediaUrl;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('soft deleting and restoring soft-deletable models preserves local media files', function () {
    Storage::fake('public');

    Storage::disk('public')->put('articles/thumbnails/a1.webp', 'article-img');
    Storage::disk('public')->put('case-studies/cs1.webp', 'cs-img');
    Storage::disk('public')->put('case-studies/og/og1.webp', 'og-img');
    Storage::disk('public')->put('services/s1.webp', 'svc-img');

    $article = Article::factory()->create(['thumbnail' => 'articles/thumbnails/a1.webp']);
    $caseStudy = CaseStudy::factory()->create([
        'thumbnail' => 'case-studies/cs1.webp',
        'og_image' => 'case-studies/og/og1.webp',
    ]);
    $service = Service::factory()->create(['image' => 'services/s1.webp']);

    $article->delete();
    $caseStudy->delete();
    $service->delete();

    Storage::disk('public')->assertExists('articles/thumbnails/a1.webp');
    Storage::disk('public')->assertExists('case-studies/cs1.webp');
    Storage::disk('public')->assertExists('case-studies/og/og1.webp');
    Storage::disk('public')->assertExists('services/s1.webp');

    $article->restore();
    $caseStudy->restore();
    $service->restore();

    Storage::disk('public')->assertExists('articles/thumbnails/a1.webp');
    Storage::disk('public')->assertExists('case-studies/cs1.webp');
    Storage::disk('public')->assertExists('case-studies/og/og1.webp');
    Storage::disk('public')->assertExists('services/s1.webp');
});

test('force deleting soft-deletable models deletes local media files', function () {
    Storage::fake('public');

    Storage::disk('public')->put('articles/thumbnails/a1.webp', 'article-img');
    Storage::disk('public')->put('case-studies/cs1.webp', 'cs-img');
    Storage::disk('public')->put('case-studies/og/og1.webp', 'og-img');
    Storage::disk('public')->put('services/s1.webp', 'svc-img');

    $article = Article::factory()->create(['thumbnail' => 'articles/thumbnails/a1.webp']);
    $caseStudy = CaseStudy::factory()->create([
        'thumbnail' => 'case-studies/cs1.webp',
        'og_image' => 'case-studies/og/og1.webp',
    ]);
    $service = Service::factory()->create(['image' => 'services/s1.webp']);

    $article->forceDelete();
    $caseStudy->forceDelete();
    $service->forceDelete();

    Storage::disk('public')->assertMissing('articles/thumbnails/a1.webp');
    Storage::disk('public')->assertMissing('case-studies/cs1.webp');
    Storage::disk('public')->assertMissing('case-studies/og/og1.webp');
    Storage::disk('public')->assertMissing('services/s1.webp');
});

test('deleting client and testimonial permanently removes local logo and avatar files', function () {
    Storage::fake('public');

    Storage::disk('public')->put('clients/logo-a.png', 'logo-bytes');
    Storage::disk('public')->put('testimonials/avatar-a.png', 'avatar-bytes');

    $client = Client::factory()->create(['logo' => 'clients/logo-a.png']);
    $testimonial = Testimonial::factory()->create(['avatar' => 'testimonials/avatar-a.png']);

    $client->delete();
    $testimonial->delete();

    Storage::disk('public')->assertMissing('clients/logo-a.png');
    Storage::disk('public')->assertMissing('testimonials/avatar-a.png');
});

test('replacing or clearing media files removes only the old local file', function () {
    Storage::fake('public');

    Storage::disk('public')->put('clients/old-logo.png', 'old');
    Storage::disk('public')->put('clients/new-logo.png', 'new');
    Storage::disk('public')->put('testimonials/old-avatar.png', 'old');
    Storage::disk('public')->put('case-studies/og/old-og.webp', 'old');
    Storage::disk('public')->put('case-studies/og/new-og.webp', 'new');

    $client = Client::factory()->create(['logo' => 'clients/old-logo.png']);
    $testimonial = Testimonial::factory()->create(['avatar' => 'testimonials/old-avatar.png']);
    $caseStudy = CaseStudy::factory()->create(['og_image' => 'case-studies/og/old-og.webp']);

    $client->update(['logo' => 'clients/new-logo.png']);
    $testimonial->update(['avatar' => null]);
    $caseStudy->update(['og_image' => 'case-studies/og/new-og.webp']);

    Storage::disk('public')->assertMissing('clients/old-logo.png');
    Storage::disk('public')->assertExists('clients/new-logo.png');
    Storage::disk('public')->assertMissing('testimonials/old-avatar.png');
    Storage::disk('public')->assertMissing('case-studies/og/old-og.webp');
    Storage::disk('public')->assertExists('case-studies/og/new-og.webp');
});

test('external urls and unsafe paths are never deleted by media cleanup', function () {
    Storage::fake('public');

    Storage::disk('public')->put('clients/keep.png', 'keep');

    $article = Article::factory()->create(['thumbnail' => 'https://cdn.example.com/article.webp']);
    $client = Client::factory()->create(['logo' => 'https://cdn.example.com/logo.png']);
    $testimonial = Testimonial::factory()->create(['avatar' => '//cdn.example.com/avatar.png']);

    $article->forceDelete();
    $client->delete();
    $testimonial->delete();

    expect(MediaUrl::deleteIfLocal('https://cdn.example.com/article.webp'))->toBeFalse()
        ->and(MediaUrl::deleteIfLocal('http://cdn.example.com/logo.png'))->toBeFalse()
        ->and(MediaUrl::deleteIfLocal('//cdn.example.com/avatar.png'))->toBeFalse()
        ->and(MediaUrl::deleteIfLocal('../clients/keep.png'))->toBeFalse();

    Storage::disk('public')->assertExists('clients/keep.png');
});

test('failed database update preserves old media file', function () {
    Storage::fake('public');

    Storage::disk('public')->put('articles/thumbnails/old-a.webp', 'old-a');
    Storage::disk('public')->put('articles/thumbnails/new-a.webp', 'new-a');

    $existing = Article::factory()->create([
        'slug' => 'taken-slug',
        'thumbnail' => null,
    ]);

    $article = Article::factory()->create([
        'slug' => 'original-slug',
        'thumbnail' => 'articles/thumbnails/old-a.webp',
    ]);

    expect(fn () => $article->update([
        'slug' => $existing->slug,
        'thumbnail' => 'articles/thumbnails/new-a.webp',
    ]))->toThrow(QueryException::class);

    Storage::disk('public')->assertExists('articles/thumbnails/old-a.webp');
});

test('transaction rollback preserves old media file and deletes orphaned new upload', function () {
    Storage::fake('public');

    Storage::disk('public')->put('articles/thumbnails/old-tx.webp', 'old-tx');
    Storage::disk('public')->put('articles/thumbnails/new-tx.webp', 'new-tx');

    $article = Article::factory()->create([
        'thumbnail' => 'articles/thumbnails/old-tx.webp',
    ]);

    $connection = DB::connection();

    $connection->beginTransaction();

    $article->update(['thumbnail' => 'articles/thumbnails/new-tx.webp']);

    $connection->afterRollBack(static function (): void {
        MediaUrl::deleteIfLocal('articles/thumbnails/new-tx.webp', 'public');
    });

    // Before rollback, old file MUST still exist and new file exists
    Storage::disk('public')->assertExists('articles/thumbnails/old-tx.webp');
    Storage::disk('public')->assertExists('articles/thumbnails/new-tx.webp');

    $connection->rollBack();

    // After rollback: old file preserved, new orphan file cleaned up
    Storage::disk('public')->assertExists('articles/thumbnails/old-tx.webp');
    Storage::disk('public')->assertMissing('articles/thumbnails/new-tx.webp');
});

test('transaction commit deletes old media file and keeps new file', function () {
    Storage::fake('public');

    Storage::disk('public')->put('articles/thumbnails/old-commit.webp', 'old-commit');
    Storage::disk('public')->put('articles/thumbnails/new-commit.webp', 'new-commit');

    $article = Article::factory()->create([
        'thumbnail' => 'articles/thumbnails/old-commit.webp',
    ]);

    $connection = DB::connection();
    $connection->beginTransaction();

    $article->update(['thumbnail' => 'articles/thumbnails/new-commit.webp']);

    // Not deleted yet before commit!
    Storage::disk('public')->assertExists('articles/thumbnails/old-commit.webp');

    $connection->commit();

    // Deleted after commit!
    Storage::disk('public')->assertMissing('articles/thumbnails/old-commit.webp');
    Storage::disk('public')->assertExists('articles/thumbnails/new-commit.webp');
});

test('rolled back force delete preserves media file on disk', function () {
    Storage::fake('public');

    Storage::disk('public')->put('articles/thumbnails/keep-on-rollback.webp', 'keep');

    $article = Article::factory()->create([
        'thumbnail' => 'articles/thumbnails/keep-on-rollback.webp',
    ]);

    $connection = DB::connection();
    $connection->beginTransaction();

    $article->forceDelete();

    Storage::disk('public')->assertExists('articles/thumbnails/keep-on-rollback.webp');

    $connection->rollBack();

    Storage::disk('public')->assertExists('articles/thumbnails/keep-on-rollback.webp');
});
