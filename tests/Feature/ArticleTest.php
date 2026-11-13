<?php

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('category has many articles and article belongs to category', function () {
    $category = Category::factory()->create(['name' => 'Transformasi Digital', 'slug' => 'transformasi-digital']);

    $article = Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Implementasi Cloud Native untuk Perusahaan Modern',
        'slug' => 'implementasi-cloud-native',
    ]);

    expect($category->articles)->toHaveCount(1)
        ->and($category->articles->first()->id)->toBe($article->id)
        ->and($article->category->id)->toBe($category->id);
});

test('article default author is Tim Gizera and default status is draft', function () {
    $category = Category::factory()->create();

    $article = Article::create([
        'category_id' => $category->id,
        'title' => 'Artikel Default Author',
        'slug' => 'artikel-default-author',
        'content' => '<p>Konten artikel</p>',
    ]);

    expect($article->author_name)->toBe('Tim Gizera')
        ->and($article->status)->toBe('draft');
});

test('article scopes filter publication statuses correctly', function () {
    $category = Category::factory()->create();

    $published = Article::factory()->published()->create(['category_id' => $category->id]);
    $scheduled = Article::factory()->scheduled()->create(['category_id' => $category->id]);
    $draft = Article::factory()->create(['category_id' => $category->id, 'status' => 'draft']);
    $archived = Article::factory()->archived()->create(['category_id' => $category->id]);

    expect(Article::published()->pluck('id'))->toContain($published->id)
        ->and(Article::published()->pluck('id'))->not->toContain($scheduled->id)
        ->and(Article::published()->pluck('id'))->not->toContain($draft->id)
        ->and(Article::published()->pluck('id'))->not->toContain($archived->id)
        ->and(Article::scheduled()->pluck('id'))->toContain($scheduled->id)
        ->and(Article::draft()->pluck('id'))->toContain($draft->id)
        ->and(Article::archived()->pluck('id'))->toContain($archived->id);
});

test('article supports soft deletes and restore', function () {
    $category = Category::factory()->create();
    $article = Article::factory()->create(['category_id' => $category->id]);

    $articleId = $article->id;
    $article->delete();

    expect(Article::find($articleId))->toBeNull()
        ->and(Article::withTrashed()->find($articleId))->not->toBeNull()
        ->and(Article::withTrashed()->find($articleId)->trashed())->toBeTrue();

    $article->restore();

    expect(Article::find($articleId))->not->toBeNull()
        ->and(Article::find($articleId)->trashed())->toBeFalse();
});

test('slug uniqueness prevents duplicate slug even if previous article is soft deleted', function () {
    $category = Category::factory()->create();

    $article1 = Article::factory()->create([
        'category_id' => $category->id,
        'slug' => 'slug-unik-berulang',
    ]);

    $article1->delete();

    expect($article1->trashed())->toBeTrue();

    // Trying to insert an article with the same slug must throw QueryException due to unique constraint
    expect(function () use ($category) {
        Article::create([
            'category_id' => $category->id,
            'title' => 'Judul Baru',
            'slug' => 'slug-unik-berulang',
            'content' => '<p>Konten</p>',
        ]);
    })->toThrow(QueryException::class);
});

test('article sanitizes HTML content to remove scripts and iframes', function () {
    $category = Category::factory()->create();

    $article = Article::create([
        'category_id' => $category->id,
        'title' => 'Test Sanitasi XSS',
        'slug' => 'test-sanitasi-xss',
        'content' => '<h2>Judul</h2><script>alert("hack")</script><iframe src="malicious.com"></iframe><p onclick="steal()">Teks aman</p>',
    ]);

    expect($article->content)->not->toContain('<script>')
        ->and($article->content)->not->toContain('</script>')
        ->and($article->content)->not->toContain('<iframe')
        ->and($article->content)->not->toContain('onclick')
        ->and($article->content)->toContain('<h2>Judul</h2>')
        ->and($article->content)->toContain('Teks aman');
});
