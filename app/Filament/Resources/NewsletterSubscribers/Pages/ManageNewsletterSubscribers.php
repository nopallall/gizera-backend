<?php

namespace App\Filament\Resources\NewsletterSubscribers\Pages;

use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManageNewsletterSubscribers extends ManageRecords
{
    protected static string $resource = NewsletterSubscriberResource::class;

    protected static ?string $title = 'Subscriber Newsletter';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Ekspor CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(function (): StreamedResponse {
                    $subscribers = $this->getFilteredTableQuery()
                        ->orderByDesc('created_at')
                        ->get();

                    return NewsletterSubscriberResource::streamCsvDownload($subscribers);
                }),

            CreateAction::make()
                ->label('Tambah Subscriber')
                ->mutateDataUsing(function (array $data): array {
                    $data['email'] = trim(strtolower((string) $data['email']));

                    if (($data['is_active'] ?? true) === true) {
                        $data['subscribed_at'] = now();
                    }

                    return $data;
                }),
        ];
    }
}
