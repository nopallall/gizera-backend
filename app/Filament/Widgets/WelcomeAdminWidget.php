<?php

namespace App\Filament\Widgets;

use Carbon\Carbon;
use Filament\Facades\Filament;
use Filament\Widgets\Widget;

class WelcomeAdminWidget extends Widget
{
    protected static ?int $sort = 1;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.welcome-admin-widget';

    public function getGreeting(): string
    {
        $hour = (int) Carbon::now()->format('H');

        if ($hour >= 4 && $hour < 11) {
            return 'Selamat Pagi';
        }

        if ($hour >= 11 && $hour < 15) {
            return 'Selamat Siang';
        }

        if ($hour >= 15 && $hour < 19) {
            return 'Selamat Sore';
        }

        return 'Selamat Malam';
    }

    public function getUserName(): string
    {
        $user = Filament::auth()->user();

        return $user?->name ?? 'Admin Gizera';
    }

    public function getFormattedDate(): string
    {
        return Carbon::now()->translatedFormat('l, d F Y');
    }
}
