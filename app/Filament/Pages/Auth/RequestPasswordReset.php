<?php

namespace App\Filament\Pages\Auth;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Models\Contracts\FilamentUser;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Password;
use LogicException;
use SensitiveParameter;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    public function getTitle(): string|Htmlable
    {
        return 'Lupa Kata Sandi — Gizera CMS';
    }

    public function getHeading(): string|Htmlable|null
    {
        return 'Atur Ulang Kata Sandi';
    }

    public function request(): void
    {
        try {
            $this->rateLimit(2);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return;
        }

        $data = $this->form->getState();

        $status = Password::broker(Filament::getAuthPasswordBroker())->sendResetLink(
            $this->getCredentialsFromFormData($data),
            function (CanResetPassword $user, #[SensitiveParameter] string $token): void {
                if (
                    ($user instanceof FilamentUser) &&
                    (! $user->canAccessPanel(Filament::getCurrentOrDefaultPanel()))
                ) {
                    return;
                }

                if (! method_exists($user, 'notify')) {
                    $userClass = $user::class;

                    throw new LogicException("Model [{$userClass}] does not have a [notify()] method.");
                }

                $notification = app(ResetPasswordNotification::class, ['token' => $token]);
                $notification->url = Filament::getResetPasswordUrl($token, $user);

                $user->notify($notification);

                if (class_exists(PasswordResetLinkSent::class)) {
                    event(new PasswordResetLinkSent($user));
                }
            },
        );

        if ($status === Password::RESET_THROTTLED) {
            $this->getFailureNotification($status)?->send();

            return;
        }

        // Prevent account enumeration by returning the same generic confirmation
        // whether the email exists or not.
        $this->getGenericSentNotification()->send();

        $this->form->fill();
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Alamat Email Terdaftar')
            ->placeholder('admin@gizera.id')
            ->email()
            ->required()
            ->autocomplete()
            ->autofocus()
            ->validationMessages([
                'required' => 'Alamat email wajib diisi.',
                'email' => 'Format alamat email tidak valid.',
            ]);
    }

    protected function getGenericSentNotification(): Notification
    {
        return Notification::make()
            ->title('Permintaan reset kata sandi diproses')
            ->body('Jika alamat email tersebut terdaftar pada sistem kami, tautan untuk mengatur ulang kata sandi telah dikirimkan.')
            ->success();
    }
}
