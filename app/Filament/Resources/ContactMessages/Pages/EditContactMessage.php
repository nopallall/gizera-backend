<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditContactMessage extends EditRecord
{
    protected static string $resource = ContactMessageResource::class;

    protected static ?string $title = 'Kelola Pesan Kontak';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (
            isset($data['status'])
            && $data['status'] !== ContactMessage::STATUS_UNREAD
            && $this->record->read_at === null
        ) {
            $data['read_at'] = now();
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()
                ->label('Detail'),
            DeleteAction::make()
                ->label('Hapus'),
        ];
    }
}
