<?php

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Auth\RequestPasswordReset;
use App\Filament\Pages\Auth\ResetPassword;
use App\Models\User;
use Filament\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('unauthenticated guest accessing admin is redirected to login', function () {
    $this->get('/admin')
        ->assertRedirect('/admin/login');
});

test('public registration is disabled on admin panel and public routes', function () {
    expect(Route::has('filament.admin.auth.register'))->toBeFalse();
    expect(Route::has('register'))->toBeFalse();

    $this->get('/admin/register')
        ->assertNotFound();

    $this->post('/admin/register', [
        'name' => 'Attacker',
        'email' => 'attacker@example.com',
        'password' => 'SecretPass123!',
    ])->assertNotFound();

    $this->postJson('/api/register', [
        'name' => 'Attacker',
        'email' => 'attacker@example.com',
        'password' => 'SecretPass123!',
        'role' => User::ROLE_ADMIN,
    ])->assertNotFound();
});

test('login page renders gizera branding, revealable password, remember me, and forgot password link', function () {
    $this->get('/admin/login')
        ->assertSuccessful()
        ->assertSee('Masuk ke Gizera CMS')
        ->assertSee('gizera-logo.png')
        ->assertSee('Lupa kata sandi?')
        ->assertSee('Ingat sesi saya');
});

test('admin can log in with valid credentials and remember me', function () {
    $user = User::factory()->create([
        'email' => 'admin@gizera.id',
        'password' => Hash::make('SecretPass123!'),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'admin@gizera.id',
            'password' => 'SecretPass123!',
            'remember' => true,
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertRedirect('/admin');

    $this->assertAuthenticatedAs($user);
});

test('admin login rejects invalid credentials', function () {
    User::factory()->create([
        'email' => 'admin@gizera.id',
        'password' => Hash::make('SecretPass123!'),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'admin@gizera.id',
            'password' => 'WrongPassword!',
        ])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});

test('logout invalidates session and redirects to root landing page', function () {
    $user = User::factory()->create();

    $this->actingAs($user);
    $oldToken = session()->token();

    $response = $this->post(route('filament.admin.auth.logout'));

    $response->assertRedirect(route('home'));
    $this->assertGuest();
    expect(session()->token())->not->toBe($oldToken);

    $this->get('/admin')->assertRedirect('/admin/login');
});

test('forgot password validates email and does not leak account existence', function () {
    Notification::fake();

    Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => 'not-an-email'])
        ->call('request')
        ->assertHasFormErrors(['email']);

    Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => 'unknown@gizera.id'])
        ->call('request')
        ->assertHasNoFormErrors()
        ->assertNotified('Permintaan reset kata sandi diproses');

    Notification::assertNothingSent();
});

test('forgot password sends reset notification for registered admin user', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'admin@gizera.id',
    ]);

    Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => 'admin@gizera.id'])
        ->call('request')
        ->assertHasNoFormErrors()
        ->assertNotified('Permintaan reset kata sandi diproses');

    Notification::assertSentTo($user, ResetPasswordNotification::class);
});

test('reset password works with valid token and updates password securely', function () {
    $user = User::factory()->create([
        'email' => 'admin@gizera.id',
        'password' => Hash::make('OldPassword123!'),
    ]);

    $token = Password::broker()->createToken($user);

    Livewire::test(ResetPassword::class, [
        'email' => $user->email,
        'token' => $token,
    ])
        ->fillForm([
            'password' => 'NewSecurePass123!',
            'passwordConfirmation' => 'NewSecurePass123!',
        ])
        ->call('resetPassword')
        ->assertHasNoFormErrors()
        ->assertRedirect('/admin/login');

    $user->refresh();
    expect(Hash::check('NewSecurePass123!', $user->password))->toBeTrue();

    // Verify login works with the new password
    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'admin@gizera.id',
            'password' => 'NewSecurePass123!',
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($user);
});

test('reset password rejects invalid token, expired token, and mismatched confirmation', function () {
    $user = User::factory()->create([
        'email' => 'admin@gizera.id',
        'password' => Hash::make('OldPassword123!'),
    ]);

    $token = Password::broker()->createToken($user);

    // Mismatched confirmation
    Livewire::test(ResetPassword::class, [
        'email' => $user->email,
        'token' => $token,
    ])
        ->fillForm([
            'password' => 'NewSecurePass123!',
            'passwordConfirmation' => 'DifferentPass123!',
        ])
        ->call('resetPassword')
        ->assertHasFormErrors(['password']);

    // Invalid token
    Livewire::test(ResetPassword::class, [
        'email' => $user->email,
        'token' => 'invalid-token-value',
    ])
        ->fillForm([
            'password' => 'NewSecurePass123!',
            'passwordConfirmation' => 'NewSecurePass123!',
        ])
        ->call('resetPassword');

    expect(Hash::check('OldPassword123!', $user->refresh()->password))->toBeTrue();

    // Expired token
    DB::table('password_reset_tokens')
        ->where('email', $user->email)
        ->update(['created_at' => now()->subHours(3)]);

    Livewire::test(ResetPassword::class, [
        'email' => $user->email,
        'token' => $token,
    ])
        ->fillForm([
            'password' => 'NewSecurePass123!',
            'passwordConfirmation' => 'NewSecurePass123!',
        ])
        ->call('resetPassword');

    expect(Hash::check('OldPassword123!', $user->refresh()->password))->toBeTrue();
});

test('non-admin user cannot access filament admin panel or log in', function () {
    $regularUser = User::factory()->regularUser()->create([
        'email' => 'viewer@gizera.id',
        'password' => Hash::make('SecretPass123!'),
    ]);

    $this->actingAs($regularUser)
        ->get('/admin')
        ->assertForbidden();

    auth()->logout();

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'viewer@gizera.id',
            'password' => 'SecretPass123!',
        ])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});

test('only admin role can access filament admin panel and non-admin roles are rejected', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin)
        ->get('/admin')
        ->assertSuccessful();

    $nonAdmin = User::factory()->create([
        'role' => 'editor',
    ]);
    $this->actingAs($nonAdmin)
        ->get('/admin')
        ->assertForbidden();
});

test('role cannot be manipulated via mass assignment or unauthorized requests', function () {
    $massAssigned = User::create([
        'name' => 'Attacker',
        'email' => 'attacker@example.com',
        'password' => Hash::make('SecretPass123!'),
        'role' => User::ROLE_ADMIN,
    ])->fresh();

    expect($massAssigned->role)->toBe(User::ROLE_USER);

    $massAssigned->update(['role' => User::ROLE_ADMIN]);
    expect($massAssigned->fresh()->role)->toBe(User::ROLE_USER);

    $this->actingAs($massAssigned)
        ->get('/admin')
        ->assertForbidden();
});
