<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->color('gray'),

                TextColumn::make('company')
                    ->label('Perusahaan')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('phone')
                    ->label('Telepon')
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('service')
                    ->label('Layanan')
                    ->badge()
                    ->color('info')
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        ContactMessage::STATUS_UNREAD => 'danger',
                        ContactMessage::STATUS_READ => 'info',
                        ContactMessage::STATUS_IN_PROGRESS => 'warning',
                        ContactMessage::STATUS_RESOLVED => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ContactMessage::STATUS_LABELS[$state] ?? ucfirst($state))
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Diterima')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pesan')
                    ->options(ContactMessage::STATUS_LABELS),

                Filter::make('created_at')
                    ->label('Rentang Tanggal')
                    ->schema([
                        DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Detail'),

                Action::make('markAsRead')
                    ->label('Tandai Dibaca')
                    ->icon(Heroicon::OutlinedCheck)
                    ->color('info')
                    ->visible(fn (ContactMessage $record): bool => $record->status === ContactMessage::STATUS_UNREAD)
                    ->action(fn (ContactMessage $record) => $record->markAsRead()),

                Action::make('changeStatus')
                    ->label('Ubah Status')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->color('warning')
                    ->fillForm(fn (ContactMessage $record): array => [
                        'status' => $record->status,
                    ])
                    ->schema([
                        Select::make('status')
                            ->label('Status Pesan')
                            ->options(ContactMessage::STATUS_LABELS)
                            ->required()
                            ->native(false),
                    ])
                    ->action(function (ContactMessage $record, array $data): void {
                        $updates = ['status' => $data['status']];

                        if ($data['status'] !== ContactMessage::STATUS_UNREAD && $record->read_at === null) {
                            $updates['read_at'] = now();
                        }

                        $record->update($updates);
                    }),

                Action::make('editNotes')
                    ->label('Catatan')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->color('gray')
                    ->fillForm(fn (ContactMessage $record): array => [
                        'admin_notes' => $record->admin_notes,
                    ])
                    ->schema([
                        Textarea::make('admin_notes')
                            ->label('Catatan Admin')
                            ->rows(4)
                            ->placeholder('Tambahkan catatan tindak lanjut...'),
                    ])
                    ->action(function (ContactMessage $record, array $data): void {
                        $record->update([
                            'admin_notes' => $data['admin_notes'],
                        ]);
                    }),

                EditAction::make()
                    ->label('Ubah'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markSelectedAsRead')
                        ->label('Tandai Sudah Dibaca')
                        ->icon(Heroicon::OutlinedCheck)
                        ->action(function (Collection $records): void {
                            $records->each(fn (ContactMessage $record) => $record->markAsRead());
                        })
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ]);
    }
}
