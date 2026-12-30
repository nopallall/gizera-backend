<?php

use App\Filament\Resources\NewsletterSubscribers\Pages\ManageNewsletterSubscribers;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('unauthenticated guest is redirected from newsletter subscribers resource to admin login', function () {
    $this->get('/admin/newsletter-subscribers')
        ->assertRedirect('/admin/login');
});

test('admin can access newsletter subscribers list page', function () {
    $this->actingAs($this->user)
        ->get('/admin/newsletter-subscribers')
        ->assertSuccessful();
});

test('admin can search newsletter subscribers by email', function () {
    $matching = NewsletterSubscriber::factory()->create([
        'email' => 'alpha@gizera.id',
    ]);
    $other = NewsletterSubscriber::factory()->create([
        'email' => 'beta@example.com',
    ]);

    $this->actingAs($this->user);

    Livewire::test(ManageNewsletterSubscribers::class)
        ->assertCanSeeTableRecords([$matching, $other])
        ->searchTable('alpha@gizera.id')
        ->assertCanSeeTableRecords([$matching])
        ->assertCanNotSeeTableRecords([$other]);
});

test('admin can filter newsletter subscribers by active status', function () {
    $active = NewsletterSubscriber::factory()->create([
        'email' => 'active@example.com',
        'is_active' => true,
    ]);
    $inactive = NewsletterSubscriber::factory()->create([
        'email' => 'inactive@example.com',
        'is_active' => false,
    ]);

    $this->actingAs($this->user);

    Livewire::test(ManageNewsletterSubscribers::class)
        ->filterTable('is_active', true)
        ->assertCanSeeTableRecords([$active])
        ->assertCanNotSeeTableRecords([$inactive])
        ->filterTable('is_active', false)
        ->assertCanSeeTableRecords([$inactive])
        ->assertCanNotSeeTableRecords([$active]);
});

test('admin can toggle subscriber activation status', function () {
    $subscriber = NewsletterSubscriber::factory()->create([
        'is_active' => true,
    ]);

    $this->actingAs($this->user);

    Livewire::test(ManageNewsletterSubscribers::class)
        ->callTableAction('toggleStatus', $subscriber)
        ->assertHasNoTableActionErrors();

    expect($subscriber->refresh()->is_active)->toBeFalse();

    Livewire::test(ManageNewsletterSubscribers::class)
        ->callTableAction('toggleStatus', $subscriber)
        ->assertHasNoTableActionErrors();

    expect($subscriber->refresh()->is_active)->toBeTrue();
});

test('csv export produces expected subscriber columns and rows', function () {
    $active = NewsletterSubscriber::factory()->create([
        'email' => 'export.active@example.com',
        'is_active' => true,
    ]);
    $inactive = NewsletterSubscriber::factory()->create([
        'email' => 'export.inactive@example.com',
        'is_active' => false,
    ]);

    $this->actingAs($this->user);

    $component = Livewire::test(ManageNewsletterSubscribers::class)
        ->callAction('exportCsv')
        ->assertFileDownloaded(null, null, 'text/csv; charset=UTF-8');

    $csvContent = base64_decode((string) data_get($component->effects, 'download.content'));

    expect($csvContent)
        ->toContain('Email,Status,"Tanggal Berlangganan",Dibuat')
        ->toContain($active->email.',Aktif')
        ->toContain($inactive->email.',Nonaktif');
});
