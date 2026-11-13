<?php

test('returns a successful response for home', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
});

test('api health check endpoint returns healthy status', function () {
    $response = $this->getJson('/api/v1/health');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Gizera API is running',
        ]);
});
