<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('root landing page renders progressive scroll reveal and reduced motion support', function () {
    $this->get('/')
        ->assertSuccessful()
        ->assertSee('data-reveal', false)
        ->assertSee('IntersectionObserver', false)
        ->assertSee('prefers-reduced-motion', false);
});

test('admin dashboard and auth pages include motion design tokens, nav progress bar, and reduced motion rules', function () {
    $this->get('/admin/login')
        ->assertSuccessful()
        ->assertSee('gizera-nav-progress', false)
        ->assertSee('prefers-reduced-motion', false);

    $this->get('/admin/password-reset/request')
        ->assertSuccessful()
        ->assertSee('Atur Ulang Kata Sandi');

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/admin')
        ->assertSuccessful()
        ->assertSee('gizera-nav-progress', false)
        ->assertSee('gizera-skeleton', false)
        ->assertSee('wire:loading wire:target="$refresh" style="display: none;"', false)
        ->assertDontSee('wire:loading.flex class="fi-wi-activity-list"', false)
        ->assertSee('livewire:navigating', false);
});
