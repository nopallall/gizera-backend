<?php

use App\Filament\Resources\Faqs\Pages\ManageFaqs;
use App\Models\Faq;
use App\Models\User;
use Database\Seeders\FaqSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('faqs index returns only active faqs ordered by display_order ascending', function () {
    Faq::factory()->create([
        'question' => 'Pertanyaan Kedua?',
        'answer' => '<p>Jawaban kedua.</p>',
        'category' => null,
        'display_order' => 2,
        'is_active' => true,
    ]);

    Faq::factory()->create([
        'question' => 'Pertanyaan Pertama?',
        'answer' => '<p>Jawaban pertama.</p>',
        'category' => 'Layanan',
        'display_order' => 1,
        'is_active' => true,
    ]);

    Faq::factory()->create([
        'question' => 'Pertanyaan Nonaktif?',
        'display_order' => 0,
        'is_active' => false,
    ]);

    $response = $this->getJson('/api/v1/faqs');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Data berhasil diambil',
        ])
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.question', 'Pertanyaan Pertama?')
        ->assertJsonPath('data.0.category', 'Layanan')
        ->assertJsonPath('data.1.question', 'Pertanyaan Kedua?')
        ->assertJsonPath('data.1.category', null)
        ->assertJsonMissingPath('data.0.is_active');
});

test('faqs index can filter by category and handles sql injection safely', function () {
    Faq::factory()->create(['question' => 'Q1?', 'category' => 'Layanan', 'is_active' => true]);
    Faq::factory()->create(['question' => 'Q2?', 'category' => 'Umum', 'is_active' => true]);
    Faq::factory()->create(['question' => 'Q3?', 'category' => 'Layanan', 'is_active' => false]);

    $this->getJson('/api/v1/faqs?category=Layanan')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.question', 'Q1?');

    // SQL injection-like input must not break query or return unauthorized records
    $this->getJson('/api/v1/faqs?category='.urlencode("' OR '1'='1"))
        ->assertOk()
        ->assertJsonCount(0, 'data');

    // Invalid oversized category parameter returns 422
    $this->getJson('/api/v1/faqs?category='.str_repeat('a', 101))
        ->assertUnprocessable();
});

test('faq answer is sanitized with HtmlSanitizer against XSS', function () {
    $faq = Faq::factory()->create([
        'question' => 'Apakah aman?',
        'answer' => '<p>Ya, <strong>aman</strong>.<script>alert("xss")</script><img src="x" onerror="alert(1)"></p>',
    ]);

    expect($faq->answer)->not->toContain('<script>')
        ->and($faq->answer)->not->toContain('onerror')
        ->and($faq->answer)->toContain('<p>')
        ->and($faq->answer)->toContain('<strong>aman</strong>');
});

test('faq seeder seeds 6 actual faqs idempotently without overwriting admin edits', function () {
    (new FaqSeeder)->run();

    expect(Faq::query()->count())->toBe(6);

    $first = Faq::query()->where('display_order', 1)->firstOrFail();
    $first->update(['category' => 'Kategori Admin']);

    (new FaqSeeder)->run();

    expect(Faq::query()->count())->toBe(6)
        ->and($first->refresh()->category)->toBe('Kategori Admin');
});

test('admin can manage faqs via filament resource', function () {
    $this->get('/admin/faqs')->assertRedirect('/admin/login');

    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(ManageFaqs::class)
        ->callAction('create', [
            'question' => 'Bagaimana sistem dukungan 24/7?',
            'answer' => '<p>Tim kami siap membantu <strong>24/7</strong>.</p>',
            'category' => 'Layanan',
            'display_order' => 1,
            'is_active' => true,
        ])
        ->assertHasNoActionErrors();

    $faq = Faq::query()->where('question', 'Bagaimana sistem dukungan 24/7?')->first();
    expect($faq)->not->toBeNull()
        ->and($faq->category)->toBe('Layanan');
});
