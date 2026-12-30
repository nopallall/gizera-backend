<?php

use App\Http\Requests\Api\StoreContactRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('contact form can be submitted successfully with required fields only', function () {
    $payload = [
        'name' => 'Budi Santoso',
        'email' => 'budi.santoso@example.com',
        'message' => 'Halo, kami ingin mendiskusikan kebutuhan sistem untuk perusahaan kami.',
    ];

    $response = $this->postJson('/api/contact', $payload);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Pesan Anda berhasil dikirim. Tim Gizera akan segera menghubungi Anda.',
            'data' => [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'company' => null,
                'phone' => null,
                'service' => null,
                'message' => 'Halo, kami ingin mendiskusikan kebutuhan sistem untuk perusahaan kami.',
            ],
        ])
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'name',
                'email',
                'company',
                'phone',
                'service',
                'message',
                'created_at',
            ],
        ]);

    $this->assertDatabaseHas('contact_messages', [
        'name' => 'Budi Santoso',
        'email' => 'budi.santoso@example.com',
        'company' => null,
        'phone' => null,
        'service' => null,
        'message' => 'Halo, kami ingin mendiskusikan kebutuhan sistem untuk perusahaan kami.',
    ]);
});

test('contact form can be submitted successfully with all fields', function () {
    $payload = [
        'name' => 'Siti Nurhaliza',
        'email' => 'siti@ptnusantara.co.id',
        'company' => 'PT Nusantara Maju',
        'phone' => '081234567890',
        'service' => 'Konsultan IT & Tata Kelola',
        'message' => 'Mohon penawaran untuk audit IT dan roadmap transformasi digital tahun depan.',
    ];

    $response = $this->postJson('/api/contact', $payload);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'data' => [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@ptnusantara.co.id',
                'company' => 'PT Nusantara Maju',
                'phone' => '081234567890',
                'service' => 'Konsultan IT & Tata Kelola',
                'message' => 'Mohon penawaran untuk audit IT dan roadmap transformasi digital tahun depan.',
            ],
        ]);

    $this->assertDatabaseHas('contact_messages', [
        'email' => 'siti@ptnusantara.co.id',
        'service' => 'Konsultan IT & Tata Kelola',
    ]);
});

test('contact form normalizes legacy english service name to official indonesian label', function () {
    $payload = [
        'name' => 'Agus Wijaya',
        'email' => 'agus@example.com',
        'service' => 'Growth Consulting',
        'message' => 'Tertarik konsultasi strategi tata kelola IT.',
    ];

    $response = $this->postJson('/api/contact', $payload);

    $response->assertStatus(201)
        ->assertJsonPath('data.service', 'Konsultan IT & Tata Kelola');

    $this->assertDatabaseHas('contact_messages', [
        'email' => 'agus@example.com',
        'service' => 'Konsultan IT & Tata Kelola',
    ]);
});

test('contact form accepts each of the seven official services', function () {
    foreach (StoreContactRequest::OFFICIAL_SERVICES as $index => $serviceName) {
        $response = $this->withServerVariables(['REMOTE_ADDR' => "10.0.0.{$index}"])
            ->postJson('/api/contact', [
                'name' => "Klien {$index}",
                'email' => "client{$index}@example.com",
                'service' => $serviceName,
                'message' => "Pertanyaan untuk layanan {$serviceName}.",
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.service', $serviceName);
    }
});

test('contact form validation fails when required fields are missing', function () {
    $response = $this->postJson('/api/contact', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'message']);
});

test('contact form validation fails with invalid email format', function () {
    $response = $this->postJson('/api/contact', [
        'name' => 'Rian Hidayat',
        'email' => 'bukan-email-valid',
        'message' => 'Ingin bertanya mengenai layanan.',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('contact form validation fails when service is not in official list', function () {
    $response = $this->postJson('/api/contact', [
        'name' => 'Rian Hidayat',
        'email' => 'rian@example.com',
        'service' => 'Layanan Tidak Diketahui',
        'message' => 'Pertanyaan layanan tidak valid.',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['service']);
});

test('contact form validation fails when message exceeds 5000 characters', function () {
    $response = $this->postJson('/api/contact', [
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'message' => str_repeat('a', 5001),
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['message']);
});

test('contact form rate limiting limits excessive requests with 429', function () {
    $payload = [
        'name' => 'Spam Tester',
        'email' => 'spam@example.com',
        'message' => 'Testing rate limiting throttling.',
    ];

    // Throttle diset 5 per menit
    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/contact', $payload)->assertStatus(201);
    }

    $sixthResponse = $this->postJson('/api/contact', $payload);
    $sixthResponse->assertStatus(429);
});
