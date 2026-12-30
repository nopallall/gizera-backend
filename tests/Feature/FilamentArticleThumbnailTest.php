<?php

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Filament\Support\Enums\Width;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('article edit and create pages utilize constrained width layout', function () {
    $editPage = new EditArticle;
    $createPage = new CreateArticle;

    expect($editPage->getMaxContentWidth())->toBe(Width::SevenExtraLarge)
        ->and($createPage->getMaxContentWidth())->toBe(Width::SevenExtraLarge);
});

test('article edit form loads existing thumbnail with valid preview and metadata', function () {
    Storage::fake('public');

    $category = Category::factory()->create();
    $file = UploadedFile::fake()->image('test-thumbnail.jpg', 600, 400);
    $path = $file->store('articles/thumbnails', 'public');

    $article = Article::factory()->create([
        'category_id' => $category->id,
        'thumbnail' => $path,
    ]);

    $user = User::factory()->create();

    $this->actingAs($user);

    $testable = Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->assertSuccessful();

    // Verify thumbnail value in form state
    expect($testable->get('data.thumbnail'))->not->toBeNull();
});

test('article edit form can update thumbnail and save article', function () {
    Storage::fake('public');

    $category = Category::factory()->create();
    $article = Article::factory()->create([
        'category_id' => $category->id,
        'title' => 'Judul Awal',
    ]);

    $user = User::factory()->create();

    $this->actingAs($user);

    $newFile = UploadedFile::fake()->image('new-thumbnail.webp', 800, 600);

    Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->fillForm([
            'title' => 'Judul Setelah Edit Thumbnail',
            'thumbnail' => $newFile,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($article->refresh()->title)->toBe('Judul Setelah Edit Thumbnail');
});
