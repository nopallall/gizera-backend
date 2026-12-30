<?php

namespace App\Filament\Resources\NewsletterSubscribers;

use App\Filament\Resources\NewsletterSubscribers\Pages\ManageNewsletterSubscribers;
use App\Models\NewsletterSubscriber;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class NewsletterSubscriberResource extends Resource
{
    protected static ?string $model = NewsletterSubscriber::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Subscriber Newsletter';

    protected static ?string $modelLabel = 'Subscriber';

    protected static ?string $pluralModelLabel = 'Subscriber Newsletter';

    protected static string|UnitEnum|null $navigationGroup = 'Komunikasi & Leads';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'email';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Alamat Email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(NewsletterSubscriber::class, 'email', ignoreRecord: true),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('medium'),

                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->sortable(),

                TextColumn::make('subscribed_at')
                    ->label('Tanggal Berlangganan')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Langganan')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),
            ])
            ->recordActions([
                Action::make('toggleStatus')
                    ->label(fn (NewsletterSubscriber $record): string => $record->is_active ? 'Nonaktifkan' : 'Aktifkan')
                    ->icon(fn (NewsletterSubscriber $record): Heroicon => $record->is_active ? Heroicon::OutlinedPauseCircle : Heroicon::OutlinedCheckCircle)
                    ->color(fn (NewsletterSubscriber $record): string => $record->is_active ? 'warning' : 'success')
                    ->action(function (NewsletterSubscriber $record): void {
                        $nextState = ! $record->is_active;

                        $record->update([
                            'is_active' => $nextState,
                            'subscribed_at' => $nextState ? ($record->subscribed_at ?? now()) : $record->subscribed_at,
                        ]);
                    }),

                EditAction::make()
                    ->label('Ubah'),

                DeleteAction::make()
                    ->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activate')
                        ->label('Aktifkan Terpilih')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->action(function (Collection $records): void {
                            $records->each(fn (NewsletterSubscriber $record) => $record->update([
                                'is_active' => true,
                                'subscribed_at' => $record->subscribed_at ?? now(),
                            ]));
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('deactivate')
                        ->label('Nonaktifkan Terpilih')
                        ->icon(Heroicon::OutlinedPauseCircle)
                        ->color('warning')
                        ->action(function (Collection $records): void {
                            $records->each(fn (NewsletterSubscriber $record) => $record->update([
                                'is_active' => false,
                            ]));
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('exportSelectedCsv')
                        ->label('Ekspor CSV Terpilih')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->action(fn (Collection $records): StreamedResponse => static::streamCsvDownload($records))
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ]);
    }

    /**
     * Stream a CSV download containing only safe subscriber fields.
     *
     * @param  iterable<int, NewsletterSubscriber>  $subscribers
     */
    public static function streamCsvDownload(iterable $subscribers): StreamedResponse
    {
        $filename = 'newsletter-subscribers-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($subscribers): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Email', 'Status', 'Tanggal Berlangganan', 'Dibuat']);

            foreach ($subscribers as $subscriber) {
                fputcsv($handle, [
                    $subscriber->email,
                    $subscriber->is_active ? 'Aktif' : 'Nonaktif',
                    $subscriber->subscribed_at?->toDateTimeString() ?? '',
                    $subscriber->created_at?->toDateTimeString() ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageNewsletterSubscribers::route('/'),
        ];
    }
}
