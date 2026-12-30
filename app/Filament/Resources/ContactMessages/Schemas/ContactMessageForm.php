<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Models\ContactMessage;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengirim')
                    ->description('Data pengirim pesan dari formulir kontak publik.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('email')
                            ->label('Email')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('company')
                            ->label('Perusahaan')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('-'),

                        TextInput::make('phone')
                            ->label('Telepon')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('-'),

                        TextInput::make('service')
                            ->label('Layanan Diminati')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('-')
                            ->columnSpanFull(),

                        Textarea::make('message')
                            ->label('Isi Pesan')
                            ->disabled()
                            ->dehydrated(false)
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Tindak Lanjut Admin')
                    ->description('Kelola status penanganan pesan dan catatan internal tim.')
                    ->schema([
                        Select::make('status')
                            ->label('Status Pesan')
                            ->options(ContactMessage::STATUS_LABELS)
                            ->required()
                            ->native(false),

                        Textarea::make('admin_notes')
                            ->label('Catatan Admin')
                            ->rows(4)
                            ->placeholder('Tambahkan catatan hasil tindak lanjut, PIC, atau ringkasan komunikasi...')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
