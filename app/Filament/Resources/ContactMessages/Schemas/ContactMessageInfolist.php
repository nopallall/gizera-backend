<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Models\ContactMessage;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengirim')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama'),

                        TextEntry::make('email')
                            ->label('Email')
                            ->copyable(),

                        TextEntry::make('company')
                            ->label('Perusahaan')
                            ->placeholder('-'),

                        TextEntry::make('phone')
                            ->label('Nomor Telepon')
                            ->placeholder('-'),

                        TextEntry::make('service')
                            ->label('Layanan')
                            ->badge()
                            ->color('info')
                            ->placeholder('Tidak dipilih'),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                ContactMessage::STATUS_UNREAD => 'danger',
                                ContactMessage::STATUS_READ => 'info',
                                ContactMessage::STATUS_IN_PROGRESS => 'warning',
                                ContactMessage::STATUS_RESOLVED => 'success',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => ContactMessage::STATUS_LABELS[$state] ?? ucfirst($state)),

                        TextEntry::make('created_at')
                            ->label('Dikirim Pada')
                            ->dateTime('d M Y, H:i'),

                        TextEntry::make('read_at')
                            ->label('Dibaca Pada')
                            ->dateTime('d M Y, H:i')
                            ->placeholder('Belum dibaca'),
                    ])
                    ->columns(2),

                Section::make('Isi Pesan')
                    ->schema([
                        TextEntry::make('message')
                            ->label('Pesan')
                            ->columnSpanFull(),
                    ]),

                Section::make('Catatan Internal')
                    ->schema([
                        TextEntry::make('admin_notes')
                            ->label('Catatan Admin')
                            ->placeholder('Belum ada catatan admin.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
