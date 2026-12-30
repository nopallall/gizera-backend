<?php

use App\Models\CaseStudy;
use App\Models\SiteSetting;
use App\Support\HtmlSanitizer;
use App\Support\MediaUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

test('BUG-03: unknown api route returns 404 without stack trace even when app debug is true', function () {
    config(['app.debug' => true]);

    $response = $this->getJson('/api/v1/rute-yang-tidak-ada');

    $response->assertNotFound()
        ->assertExactJson([
            'success' => false,
            'message' => 'Endpoint tidak ditemukan.',
        ])
        ->assertJsonMissingPath('exception')
        ->assertJsonMissingPath('file')
        ->assertJsonMissingPath('line')
        ->assertJsonMissingPath('trace');
});

test('BUG-03: disallowed http method returns 405 with Allow header and without stack trace', function () {
    config(['app.debug' => true]);

    $response = $this->postJson('/api/v1/faqs');

    $response->assertStatus(405)
        ->assertHeader('Allow')
        ->assertExactJson([
            'success' => false,
            'message' => 'Metode tidak diizinkan.',
        ])
        ->assertJsonMissingPath('exception')
        ->assertJsonMissingPath('file')
        ->assertJsonMissingPath('line')
        ->assertJsonMissingPath('trace');

    expect($response->headers->get('Allow'))->toContain('GET');
});

test('BUG-01: site settings cache stores serialization-safe array across file and database drivers', function (string $driver) {
    config(['cache.default' => $driver]);
    Cache::store($driver)->flush();

    $settings = SiteSetting::query()->create([
        'company_name' => 'Gizera',
        'email' => 'contact@gizera.co.id',
        'copyright_text' => '© 2026 Gizera. Seluruh hak cipta dilindungi.',
    ]);

    // Cache miss
    $firstResponse = $this->getJson('/api/v1/site-settings');
    $firstResponse->assertOk()
        ->assertJsonPath('data.company_name', 'Gizera')
        ->assertJsonPath('data.email', 'contact@gizera.co.id');

    $cachedValue = Cache::store($driver)->get(SiteSetting::CACHE_KEY);
    expect($cachedValue)->toBeArray()
        ->and($cachedValue)->not->toBeInstanceOf(SiteSetting::class);

    // Cache hit
    $secondResponse = $this->getJson('/api/v1/site-settings');
    $secondResponse->assertOk()
        ->assertExactJson($firstResponse->json());

    // Update invalidates cache and subsequent request returns fresh data
    $settings->update([
        'company_name' => 'Gizera Indonesia',
        'phone' => '+62 21 5550100',
    ]);

    expect(Cache::store($driver)->has(SiteSetting::CACHE_KEY))->toBeFalse();

    $thirdResponse = $this->getJson('/api/v1/site-settings');
    $thirdResponse->assertOk()
        ->assertJsonPath('data.company_name', 'Gizera Indonesia')
        ->assertJsonPath('data.phone', '+62 21 5550100');
})->with([
    'file driver' => ['file'],
    'database driver' => ['database'],
]);

test('BUG-04: validation errors use consistent Indonesian messages and envelope format', function (string $uri, string $field, string $expectedMessage) {
    $response = $this->getJson($uri);

    $response->assertUnprocessable()
        ->assertJson([
            'success' => false,
            'message' => 'Validasi gagal.',
        ])
        ->assertJsonValidationErrors([$field])
        ->assertJsonPath("errors.{$field}.0", $expectedMessage);
})->with([
    'case-studies page=0' => ['/api/v1/case-studies?page=0', 'page', 'Parameter page minimal 1.'],
    'case-studies per_page=0' => ['/api/v1/case-studies?per_page=0', 'per_page', 'Parameter per_page minimal 1 item.'],
    'case-studies per_page=51' => ['/api/v1/case-studies?per_page=51', 'per_page', 'Parameter per_page tidak boleh lebih dari 50 item.'],
    'portfolios page=0' => ['/api/v1/portfolios?page=0', 'page', 'Parameter page minimal 1.'],
    'case-studies industry > 100' => ['/api/v1/case-studies?industry='.str_repeat('a', 101), 'industry', 'Parameter industry tidak boleh lebih dari 100 karakter.'],
    'articles category > 100' => ['/api/v1/articles?category='.str_repeat('a', 101), 'category', 'Parameter category tidak boleh lebih dari 100 karakter.'],
    'faqs category > 100' => ['/api/v1/faqs?category='.str_repeat('a', 101), 'category', 'Parameter category tidak boleh lebih dari 100 karakter.'],
]);

test('BUG-04: controller 404 responses use consistent Indonesian error envelope', function (string $uri) {
    $this->getJson($uri)
        ->assertNotFound()
        ->assertJsonStructure(['success', 'message'])
        ->assertJson(['success' => false]);
})->with([
    'article detail 404' => ['/api/v1/articles/slug-tidak-ada'],
    'case study detail 404' => ['/api/v1/case-studies/slug-tidak-ada'],
    'portfolio detail 404' => ['/api/v1/portfolios/slug-tidak-ada'],
    'service detail 404' => ['/api/v1/services/slug-tidak-ada'],
    'unknown route 404' => ['/api/v1/rute-tidak-ada'],
]);

test('BUG-05: html sanitizer strips unsupported table tags and xss payloads while preserving safe html', function () {
    $dirty = '<p>Teks <strong>aman</strong> dan <a href="https://gizera.co.id">tautan</a>.</p>'
        .'<ul><li>Butir satu</li></ul>'
        .'<table><thead><tr><th>Kolom</th></tr></thead><tbody><tr><td>Nilai</td></tr></tbody></table>'
        .'<script>alert("xss")</script>'
        .'<img src="https://gizera.co.id/logo.png" onerror="alert(1)" onclick="alert(2)" alt="Logo">'
        .'<a href="javascript:alert(1)">Bahaya</a>';

    $clean = HtmlSanitizer::sanitize($dirty);

    expect($clean)->toContain('<p>Teks <strong>aman</strong>')
        ->toContain('<ul><li>Butir satu</li></ul>')
        ->toContain('https://gizera.co.id')
        ->not->toContain('<table')
        ->not->toContain('<tr')
        ->not->toContain('<td')
        ->not->toContain('<script')
        ->not->toContain('onerror')
        ->not->toContain('onclick')
        ->not->toContain('javascript:');
});

test('CORS: allows configured localhost and preview origins while rejecting foreign origins', function () {
    $allowedPreflight = $this->withHeaders([
        'Origin' => 'http://localhost:5173',
        'Access-Control-Request-Method' => 'GET',
    ])->options('/api/v1/faqs');

    $allowedPreflight->assertNoContent()
        ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173');

    $foreignResponse = $this->withHeaders([
        'Origin' => 'https://situs-asing.example',
    ])->getJson('/api/v1/faqs');

    $foreignResponse->assertOk();
    expect($foreignResponse->headers->get('Access-Control-Allow-Origin'))->toBeNull();
});

test('MediaUrl: resolves local storage paths using configured public disk url', function () {
    config(['filesystems.disks.public.url' => 'https://api.gizera.co.id/storage']);

    expect(MediaUrl::resolve('case-studies/thumb.webp'))
        ->toBe('https://api.gizera.co.id/storage/case-studies/thumb.webp')
        ->and(MediaUrl::resolve('https://cdn.gizera.co.id/image.webp'))
        ->toBe('https://cdn.gizera.co.id/image.webp')
        ->and(MediaUrl::resolve(null))->toBeNull();
});

test('CS-20: draft case study is hidden from public list, detail, and related endpoints', function () {
    $draft = CaseStudy::factory()->create([
        'status' => 'draft',
        'slug' => 'draft-case-study-qa',
    ]);

    $this->getJson('/api/v1/case-studies')
        ->assertOk()
        ->assertJsonCount(0, 'data');

    $this->getJson('/api/v1/portfolios')
        ->assertOk()
        ->assertJsonCount(0, 'data');

    $this->getJson('/api/v1/case-studies/'.$draft->slug)->assertNotFound();
    $this->getJson('/api/v1/portfolios/'.$draft->slug)->assertNotFound();
    $this->getJson('/api/v1/case-studies/'.$draft->slug.'/related')->assertNotFound();
    $this->getJson('/api/v1/portfolios/'.$draft->slug.'/related')->assertNotFound();
});

test('rate limiting returns 429 with safe json error envelope and headers when limit exceeded', function () {
    $ip = '203.0.113.10';
    $apiKey = md5('api-v1'.$ip);
    $contactKey = md5('contact-form'.$ip);
    $newsletterKey = md5('newsletter-form'.$ip);

    RateLimiter::clear($apiKey);
    RateLimiter::clear($contactKey);
    RateLimiter::clear($newsletterKey);

    try {
        for ($i = 0; $i < 60; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->getJson('/api/v1/health')
                ->assertOk();
        }

        $api429 = $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->getJson('/api/v1/health');

        $api429->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertHeader('X-RateLimit-Limit', '60')
            ->assertExactJson([
                'success' => false,
                'message' => 'Terlalu banyak permintaan. Silakan coba lagi nanti.',
            ]);

        for ($i = 0; $i < 5; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->postJson('/api/contact', [
                    'name' => 'QA Tester',
                    'email' => 'qa@example.com',
                    'message' => 'Pesan uji rate limit.',
                ])
                ->assertCreated();
        }

        $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/api/contact', [
                'name' => 'QA Tester',
                'email' => 'qa@example.com',
                'message' => 'Pesan ke-6 harus ditolak.',
            ])
            ->assertStatus(429)
            ->assertExactJson([
                'success' => false,
                'message' => 'Terlalu banyak permintaan. Silakan coba lagi nanti.',
            ]);

        for ($i = 0; $i < 5; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->postJson('/api/newsletter', [
                    'email' => 'qa@example.com',
                ]);
        }

        $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/api/newsletter', [
                'email' => 'qa@example.com',
            ])
            ->assertStatus(429)
            ->assertExactJson([
                'success' => false,
                'message' => 'Terlalu banyak permintaan. Silakan coba lagi nanti.',
            ]);
    } finally {
        RateLimiter::clear($apiKey);
        RateLimiter::clear($contactKey);
        RateLimiter::clear($newsletterKey);
    }
});
