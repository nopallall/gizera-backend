<?php

namespace App\Filament\Resources\Clients;

use App\Filament\Forms\Components\ClientLogoUploadField;
use App\Filament\Resources\Clients\Pages\ManageClients;
use App\Models\Client;
use App\Models\SiteSetting;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;

    protected static ?string $navigationLabel = 'Klien & Mitra';

    protected static ?string $modelLabel = 'Klien';

    protected static ?string $pluralModelLabel = 'Daftar Klien';

    protected static string|UnitEnum|null $navigationGroup = 'Konten Landing Page';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Klien / Perusahaan')
                    ->required()
                    ->maxLength(255),

                ClientLogoUploadField::make('clients', 'logo')
                    ->required(),

                TextInput::make('website_url')
                    ->label('Website URL')
                    ->url()
                    ->maxLength(500)
                    ->placeholder('https://example.com')
                    ->rule(static function (): Closure {
                        return static function (string $attribute, mixed $value, Closure $fail): void {
                            if (! SiteSetting::isSafeUrl(is_string($value) ? $value : null)) {
                                $fail('URL website harus menggunakan skema http:// atau https:// yang valid.');
                            }
                        };
                    }),

                TextInput::make('display_order')
                    ->label('Urutan Tampil')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('display_order', 'asc')
            ->reorderable('display_order')
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->height(36)
                    ->checkFileExistence(false),

                TextColumn::make('name')
                    ->label('Nama Klien')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('website_url')
                    ->label('Website')
                    ->placeholder('-')
                    ->limit(35)
                    ->color('gray'),

                TextColumn::make('display_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageClients::route('/'),
        ];
    }
}
