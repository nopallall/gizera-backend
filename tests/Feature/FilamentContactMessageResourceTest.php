<?php

use App\Filament\Resources\ContactMessages\Pages\EditContactMessage;
use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('unauthenticated guest is redirected from contact messages resource to admin login', function () {
    $this->get('/admin/contact-messages')
        ->assertRedirect('/admin/login');
});

test('admin can access contact messages list page', function () {
    $this->actingAs($this->user)
        ->get('/admin/contact-messages')
        ->assertSuccessful();
});

test('new contact message defaults to unread status', function () {
    $message = ContactMessage::create([
        'name' => 'Andi Pratama',
        'email' => 'andi@example.com',
        'message' => 'Ingin konsultasi sistem ERP.',
    ]);

    expect($message->status)->toBe(ContactMessage::STATUS_UNREAD);

    $this->assertDatabaseHas('contact_messages', [
        'id' => $message->id,
        'status' => 'unread',
    ]);
});

test('admin can view contact message detail page', function () {
    $message = ContactMessage::factory()->create([
        'name' => 'Rina Kusuma',
        'email' => 'rina@example.com',
        'company' => 'PT Maju Bersama',
        'message' => 'Detail pesan lengkap untuk proyek transformasi digital.',
    ]);

    $this->actingAs($this->user)
        ->get("/admin/contact-messages/{$message->id}")
        ->assertSuccessful()
        ->assertSee('Rina Kusuma')
        ->assertSee('rina@example.com')
        ->assertSee('PT Maju Bersama')
        ->assertSee('Detail pesan lengkap untuk proyek transformasi digital.');
});

test('admin can mark contact message as read and change status via table actions', function () {
    $message = ContactMessage::factory()->create([
        'status' => ContactMessage::STATUS_UNREAD,
        'read_at' => null,
    ]);

    $this->actingAs($this->user);

    Livewire::test(ListContactMessages::class)
        ->callTableAction('markAsRead', $message);

    $message->refresh();
    expect($message->status)->toBe(ContactMessage::STATUS_READ)
        ->and($message->read_at)->not->toBeNull();

    Livewire::test(ListContactMessages::class)
        ->callTableAction('changeStatus', $message, [
            'status' => ContactMessage::STATUS_IN_PROGRESS,
        ])
        ->assertHasNoTableActionErrors();

    expect($message->refresh()->status)->toBe(ContactMessage::STATUS_IN_PROGRESS);
});

test('admin can save admin_notes via edit page and table action', function () {
    $message = ContactMessage::factory()->create([
        'status' => ContactMessage::STATUS_UNREAD,
        'admin_notes' => null,
    ]);

    $this->actingAs($this->user);

    Livewire::test(ListContactMessages::class)
        ->callTableAction('editNotes', $message, [
            'admin_notes' => 'Sudah dihubungi via WhatsApp.',
        ])
        ->assertHasNoTableActionErrors();

    expect($message->refresh()->admin_notes)->toBe('Sudah dihubungi via WhatsApp.');

    Livewire::test(EditContactMessage::class, [
        'record' => $message->getRouteKey(),
    ])
        ->fillForm([
            'status' => ContactMessage::STATUS_RESOLVED,
            'admin_notes' => 'Penawaran telah dikirim melalui email.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $message->refresh();
    expect($message->status)->toBe(ContactMessage::STATUS_RESOLVED)
        ->and($message->admin_notes)->toBe('Penawaran telah dikirim melalui email.')
        ->and($message->read_at)->not->toBeNull();
});

test('admin can filter contact messages by status', function () {
    $unread = ContactMessage::factory()->create([
        'name' => 'Pengirim Unread',
        'status' => ContactMessage::STATUS_UNREAD,
    ]);
    $resolved = ContactMessage::factory()->create([
        'name' => 'Pengirim Resolved',
        'status' => ContactMessage::STATUS_RESOLVED,
    ]);

    $this->actingAs($this->user);

    Livewire::test(ListContactMessages::class)
        ->assertCanSeeTableRecords([$unread, $resolved])
        ->filterTable('status', ContactMessage::STATUS_UNREAD)
        ->assertCanSeeTableRecords([$unread])
        ->assertCanNotSeeTableRecords([$resolved]);
});
