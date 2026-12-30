<?php

test('returns a successful response for home', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Gizera Backend System')
        ->assertSee('Open CMS Dashboard')
        ->assertSee('/admin')
        ->assertSee('/api/v1/health');
});

test('api health check endpoint returns healthy status', function () {
    $response = $this->getJson('/api/v1/health');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Gizera API is running',
        ]);
});
