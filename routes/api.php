<?php

use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')
    ->middleware('throttle:api-v1')
    ->group(function () {
        Route::get('/health', function () {
            return response()->json([
                'success' => true,
                'message' => 'Gizera API is running',
            ]);
        });

        Route::get('/articles', [ArticleController::class, 'index'])
            ->name('api.v1.articles.index');

        Route::get('/articles/popular', [ArticleController::class, 'popular'])
            ->name('api.v1.articles.popular');

        Route::get('/articles/{slug}/related', [ArticleController::class, 'related'])
            ->name('api.v1.articles.related');

        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('api.v1.categories.index');

        Route::get('/articles/{slug}', [ArticleController::class, 'show'])
            ->name('api.v1.articles.show');
    });
