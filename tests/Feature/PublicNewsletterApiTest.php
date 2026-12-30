<?php

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('newsletter subscription succeeds for new valid email with 201', function () {
    $payload = [
        'email' => 'subscriber.baru@example.com',
    ];

    $response = $this->postJson('/api/newsletter', $payload);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Terima kasih telah berlangganan newsletter kami.',
            'data' => [
                'email' => 'subscriber.baru@example.com',
                'is_active' => true,
            ],
        ])
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'email',
                'is_active',
                'subscribed_at',
            ],
        ]);

    $this->assertDatabaseHas('newsletter_subscribers', [
        'email' => 'subscriber.baru@example.com',
        'is_active' => true,
    ]);
});

test('newsletter subscription handles duplicate email idempotently with 200', function () {
    $email = 'existing.subscriber@example.com';

    // Pendaftaran pertama (201)
    $firstResponse = $this->postJson('/api/newsletter', ['email' => $email]);
    $firstResponse->assertStatus(201);

    // Pendaftaran kedua dengan email yang sama (200 - Idempotent)
    $secondResponse = $this->postJson('/api/newsletter', ['email' => $email]);
    $secondResponse->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Email Anda sudah terdaftar dalam newsletter kami.',
            'data' => [
                'email' => $email,
                'is_active' => true,
            ],
        ]);

    // Pastikan tidak ada duplikasi data di database
    expect(NewsletterSubscriber::where('email', $email)->count())->toBe(1);
});

test('newsletter subscription reactivates inactive subscriber with 200', function () {
    $subscriber = NewsletterSubscriber::factory()->create([
        'email' => 'inactive.user@example.com',
        'is_active' => false,
    ]);

    $response = $this->postJson('/api/newsletter', ['email' => 'inactive.user@example.com']);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Email Anda sudah terdaftar dalam newsletter kami.',
            'data' => [
                'email' => 'inactive.user@example.com',
                'is_active' => true,
            ],
        ]);

    expect($subscriber->fresh()->is_active)->toBeTrue();
    expect(NewsletterSubscriber::where('email', 'inactive.user@example.com')->count())->toBe(1);
});

test('newsletter subscription fails when email is missing with 422', function () {
    $response = $this->postJson('/api/newsletter', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('newsletter subscription fails when email format is invalid with 422', function () {
    $response = $this->postJson('/api/newsletter', [
        'email' => 'bukan-format-email',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('newsletter rate limiting limits excessive requests with 429', function () {
    $payload = [
        'email' => 'subscriber@test.com',
    ];

    // Throttle diset 5 per menit
    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/newsletter', $payload);
    }

    $sixthResponse = $this->postJson('/api/newsletter', $payload);
    $sixthResponse->assertStatus(429);
});
