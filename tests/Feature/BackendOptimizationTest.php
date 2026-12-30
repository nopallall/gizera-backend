<?php

use App\Http\Requests\Api\V1\ArticleIndexRequest;
use App\Http\Requests\Api\V1\CaseStudyIndexRequest;
use App\Http\Requests\Api\V1\PaginatedIndexRequest;
use App\Support\MediaUrl;
use Illuminate\Support\Facades\Schema;

it('resolves public media urls consistently', function () {
    expect(MediaUrl::resolve(null))->toBeNull()
        ->and(MediaUrl::resolve(''))->toBeNull()
        ->and(MediaUrl::resolve('https://cdn.example.com/image.webp'))->toBe('https://cdn.example.com/image.webp')
        ->and(MediaUrl::resolve('articles/thumbnails/sample.webp'))->toEndWith('/storage/articles/thumbnails/sample.webp');
});

it('has performance indexes on articles table', function () {
    expect(Schema::hasIndex('articles', ['status', 'published_at']))->toBeTrue()
        ->and(Schema::hasIndex('articles', ['views']))->toBeTrue();
});

it('shares pagination and sort helpers across index form requests', function () {
    $articleRequest = ArticleIndexRequest::create('/api/v1/articles', 'GET', [
        'per_page' => '100',
        'sort' => 'oldest',
    ]);

    $caseStudyRequest = CaseStudyIndexRequest::create('/api/v1/case-studies', 'GET', [
        'per_page' => '0',
        'sort' => 'latest',
    ]);

    expect($articleRequest)->toBeInstanceOf(PaginatedIndexRequest::class)
        ->and($caseStudyRequest)->toBeInstanceOf(PaginatedIndexRequest::class)
        ->and($articleRequest->getPerPage())->toBe(50)
        ->and($articleRequest->getSortDirection())->toBe('asc')
        ->and($caseStudyRequest->getPerPage())->toBe(1)
        ->and($caseStudyRequest->getSortDirection())->toBe('desc');
});

it('loads default localhost cors origins when env is unset', function () {
    expect(config('cors.allowed_origins'))->toContain('http://localhost:5173')
        ->toContain('http://127.0.0.1:5173');
});
