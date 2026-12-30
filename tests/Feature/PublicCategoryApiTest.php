<?php

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public categories list returns all categories ordered by name', function () {
    Category::factory()->create(['name' => 'Z-Category', 'slug' => 'z-category', 'type' => 'article']);
    Category::factory()->create(['name' => 'A-Category', 'slug' => 'a-category', 'type' => 'article']);

    $response = $this->getJson('/api/v1/categories');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Categories retrieved successfully',
        ])
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'slug',
                    'type',
                ],
            ],
        ])
        ->assertJsonPath('data.0.name', 'A-Category')
        ->assertJsonPath('data.1.name', 'Z-Category');
});

test('public categories list can filter by type parameter', function () {
    Category::factory()->create(['name' => 'Artikel News', 'slug' => 'artikel-news', 'type' => 'article']);
    Category::factory()->create(['name' => 'Portofolio Client', 'slug' => 'portofolio-client', 'type' => 'portfolio']);

    $response = $this->getJson('/api/v1/categories?type=article');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Artikel News');
});

test('public categories list rejects invalid or oversized type parameter', function () {
    $this->getJson('/api/v1/categories?type='.str_repeat('a', 101))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['type']);

    $this->getJson('/api/v1/categories?type[]=article')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['type']);
});
