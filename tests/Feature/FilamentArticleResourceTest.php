<?php

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('unauthenticated guest is redirected to admin login', function () {
    $response = $this->get('/admin/articles');
    $response->assertRedirect('/admin/login');
});

test('admin can access article list page', function () {
    $this->actingAs($this->user)
        ->get('/admin/articles')
        ->assertSuccessful()
        ->assertSee('Artikel Wawasan');
});

test('admin can access create article page', function () {
    $this->actingAs($this->user)
        ->get('/admin/articles/create')
        ->assertSuccessful()
        ->assertSee('Tambah Artikel Wawasan');
});

test('admin can access edit article page', function () {
    $category = Category::factory()->create();
    $article = Article::factory()->create(['category_id' => $category->id]);

    $this->actingAs($this->user)
        ->get("/admin/articles/{$article->id}/edit")
        ->assertSuccessful()
        ->assertSee('Edit Artikel Wawasan');
});

test('admin can access manage categories page', function () {
    $this->actingAs($this->user)
        ->get('/admin/categories')
        ->assertSuccessful()
        ->assertSee('Kategori Artikel');
});

test('livewire can render list articles component and show records', function () {
    $category = Category::factory()->create();
    $article = Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Strategi Transformasi Digital Terpadu',
    ]);

    $this->actingAs($this->user);

    Livewire::test(ListArticles::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$article]);
});

test('livewire can create article with required fields', function () {
    $category = Category::factory()->create();

    $this->actingAs($this->user);

    Livewire::test(CreateArticle::class)
        ->fillForm([
            'title' => 'Judul Artikel Baru Melalui CMS',
            'slug' => 'judul-artikel-baru-melalui-cms',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan singkat artikel',
            'content' => '<p>Konten artikel lengkap dan mendalam</p>',
            'author_name' => 'Tim Gizera',
            'status' => 'draft',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Article::where('slug', 'judul-artikel-baru-melalui-cms')->exists())->toBeTrue();
});

test('validation rejects empty required fields on article creation', function () {
    $this->actingAs($this->user);

    Livewire::test(CreateArticle::class)
        ->fillForm([
            'title' => '',
            'slug' => '',
            'category_id' => null,
            'content' => '',
        ])
        ->call('create')
        ->assertHasFormErrors(['title', 'slug', 'category_id', 'content']);
});

test('livewire can edit and update article', function () {
    $category = Category::factory()->create();
    $article = Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Judul Sebelum Update',
    ]);

    $this->actingAs($this->user);

    Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->fillForm([
            'title' => 'Judul Setelah Diperbarui',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($article->refresh()->title)->toBe('Judul Setelah Diperbarui');
});
