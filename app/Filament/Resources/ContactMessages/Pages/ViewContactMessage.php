<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    protected static ?string $title = 'Detail Pesan Kontak';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('markAsRead')
                ->label('Tandai Dibaca')
                ->icon(Heroicon::OutlinedCheck)
                ->color('info')
                ->visible(fn (): bool => $this->record->status === ContactMessage::STATUS_UNREAD)
                ->action(function (): void {
                    /** @var ContactMessage $record */
                    $record = $this->record;
                    $record->markAsRead();
                }),

            EditAction::make()
                ->label('Ubah Status & Catatan'),
        ];
    }
}
