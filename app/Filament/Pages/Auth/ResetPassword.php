<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\PasswordReset\ResetPassword as BaseResetPassword;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ResetPassword extends BaseResetPassword
{
    public function getTitle(): string|Htmlable
    {
        return 'Reset Kata Sandi — Gizera CMS';
    }

    public function getHeading(): string|Htmlable|null
    {
        return 'Buat Kata Sandi Baru';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Masukkan kata sandi baru yang kuat untuk mengamankan akun admin Anda.';
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Alamat Email')
            ->disabled()
            ->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Kata Sandi Baru')
            ->placeholder('Minimal 8 karakter')
            ->password()
            ->autocomplete('new-password')
            ->revealable(true)
            ->required()
            ->rule(PasswordRule::default())
            ->same('passwordConfirmation')
            ->validationAttribute('kata sandi baru');
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return TextInput::make('passwordConfirmation')
            ->label('Konfirmasi Kata Sandi Baru')
            ->placeholder('Ulangi kata sandi baru')
            ->password()
            ->autocomplete('new-password')
            ->revealable(true)
            ->required()
            ->dehydrated(false);
    }
}
