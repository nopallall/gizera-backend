<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\NewsletterController;
use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\CaseStudyController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ClientController;
use App\Http\Controllers\Api\V1\FaqController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\SiteSettingController;
use App\Http\Controllers\Api\V1\TestimonialController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact-form')
    ->name('api.contact.store');

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware('throttle:newsletter-form')
    ->name('api.newsletter.store');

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

        Route::get('/case-studies', [CaseStudyController::class, 'index'])
            ->name('api.v1.case-studies.index');

        Route::get('/case-studies/{slug}/related', [CaseStudyController::class, 'related'])
            ->name('api.v1.case-studies.related');

        Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])
            ->name('api.v1.case-studies.show');

        Route::get('/portfolios', [CaseStudyController::class, 'index'])
            ->name('api.v1.portfolios.index');

        Route::get('/portfolios/{slug}/related', [CaseStudyController::class, 'related'])
            ->name('api.v1.portfolios.related');

        Route::get('/portfolios/{slug}', [CaseStudyController::class, 'show'])
            ->name('api.v1.portfolios.show');

        Route::get('/articles/{slug}', [ArticleController::class, 'show'])
            ->name('api.v1.articles.show');

        Route::get('/site-settings', [SiteSettingController::class, 'show'])
            ->name('api.v1.site-settings.show');

        Route::get('/services', [ServiceController::class, 'index'])
            ->name('api.v1.services.index');

        Route::get('/services/{slug}', [ServiceController::class, 'show'])
            ->name('api.v1.services.show');

        Route::get('/clients', [ClientController::class, 'index'])
            ->name('api.v1.clients.index');

        Route::get('/testimonials', [TestimonialController::class, 'index'])
            ->name('api.v1.testimonials.index');

        Route::get('/faqs', [FaqController::class, 'index'])
            ->name('api.v1.faqs.index');
    });
