<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Forms\Components\ThumbnailUploadField;
use App\Models\Service;
use Closure;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns([
                'default' => 1,
                'lg' => 3,
            ])
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Informasi Dasar')
                            ->description('Judul, slug URL, tagline, ringkasan, dan ikon layanan.')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Nama Layanan')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (string $operation, ?string $state, callable $set): void {
                                        if ($operation === 'create' && filled($state)) {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),

                                Grid::make(['default' => 1, 'md' => 2])
                                    ->schema([
                                        TextInput::make('slug')
                                            ->label('Slug URL')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(Service::class, 'slug', ignoreRecord: true)
                                            ->helperText('Otomatis dibuat dari nama layanan, dapat disesuaikan.'),

                                        Select::make('icon')
                                            ->label('Ikon Layanan')
                                            ->options(Service::ICON_OPTIONS)
                                            ->in(array_keys(Service::ICON_OPTIONS))
                                            ->native(false)
                                            ->searchable()
                                            ->placeholder('Pilih icon key'),
                                    ]),

                                TextInput::make('tagline')
                                    ->label('Tagline Singkat')
                                    ->maxLength(255),

                                Textarea::make('description')
                                    ->label('Deskripsi Ringkas')
                                    ->rows(3)
                                    ->maxLength(2000),
                            ]),

                        Section::make('Konten Detail')
                            ->description('Konten terstruktur untuk halaman detail layanan.')
                            ->schema([
                                Repeater::make('overview')
                                    ->label('Gambaran Umum (Overview)')
                                    ->simple(
                                        Textarea::make('paragraph')
                                            ->label('Paragraf')
                                            ->rows(3)
                                            ->required()
                                    )
                                    ->addActionLabel('Tambah Paragraf Overview')
                                    ->defaultItems(0)
                                    ->collapsible(),

                                Section::make('Ruang Lingkup (Scope)')
                                    ->schema([
                                        Textarea::make('scope.intro')
                                            ->label('Pengantar Scope')
                                            ->rows(2),
                                        Repeater::make('scope.items')
                                            ->label('Poin Layanan')
                                            ->simple(
                                                TextInput::make('item')
                                                    ->label('Poin')
                                                    ->required()
                                                    ->maxLength(500)
                                            )
                                            ->addActionLabel('Tambah Poin Scope')
                                            ->defaultItems(0),
                                        Textarea::make('scope.footer')
                                            ->label('Penutup Scope')
                                            ->rows(2),
                                    ])
                                    ->collapsible(),

                                Repeater::make('approach')
                                    ->label('Pendekatan Kami (Approach)')
                                    ->simple(
                                        Textarea::make('paragraph')
                                            ->label('Paragraf')
                                            ->rows(3)
                                            ->required()
                                    )
                                    ->addActionLabel('Tambah Paragraf Pendekatan')
                                    ->defaultItems(0)
                                    ->collapsible(),

                                Repeater::make('why_important')
                                    ->label('Mengapa Ini Penting')
                                    ->simple(
                                        Textarea::make('paragraph')
                                            ->label('Paragraf')
                                            ->rows(3)
                                            ->required()
                                    )
                                    ->addActionLabel('Tambah Paragraf')
                                    ->defaultItems(0)
                                    ->collapsible(),

                                Section::make('Hasil yang Diharapkan (Results)')
                                    ->schema([
                                        Textarea::make('results.intro')
                                            ->label('Pengantar Hasil')
                                            ->rows(2),
                                        Repeater::make('results.items')
                                            ->label('Poin Hasil')
                                            ->simple(
                                                TextInput::make('item')
                                                    ->label('Poin')
                                                    ->required()
                                                    ->maxLength(500)
                                            )
                                            ->addActionLabel('Tambah Poin Hasil')
                                            ->defaultItems(0),
                                    ])
                                    ->collapsible(),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Media')
                            ->schema([
                                ThumbnailUploadField::make('services', 'image')
                                    ->label('Gambar / Banner Layanan'),

                                Select::make('image_position')
                                    ->label('Posisi Gambar (object-position)')
                                    ->options(Service::IMAGE_POSITION_OPTIONS)
                                    ->default('50% 50%')
                                    ->native(false)
                                    ->rule(static function (): Closure {
                                        return static function (string $attribute, mixed $value, Closure $fail): void {
                                            if (! Service::isValidImagePosition(is_string($value) ? $value : null)) {
                                                $fail('Nilai object-position tidak valid.');
                                            }
                                        };
                                    }),
                            ]),

                        Section::make('Pengaturan Homepage')
                            ->schema([
                                Toggle::make('is_featured')
                                    ->label('Tampilkan di Homepage (Featured)')
                                    ->default(false),

                                TextInput::make('display_order')
                                    ->label('Urutan Tampil')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required(),
                            ]),

                        Section::make('SEO dan Publikasi')
                            ->description('Status publikasi dan metadata untuk optimasi mesin pencari.')
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Aktif / Dipublikasikan')
                                    ->default(true)
                                    ->helperText('Hanya layanan aktif yang ditampilkan pada Public API.'),

                                TextInput::make('seo_title')
                                    ->label('Judul SEO (Meta Title)')
                                    ->nullable()
                                    ->maxLength(255)
                                    ->validationMessages([
                                        'max' => 'Judul SEO tidak boleh lebih dari :max karakter.',
                                    ])
                                    ->helperText('Rekomendasi 50–60 karakter untuk hasil optimal di Google.')
                                    ->placeholder('Judul khusus tampilan hasil pencarian Google'),

                                Textarea::make('seo_description')
                                    ->label('Deskripsi SEO (Meta Description)')
                                    ->nullable()
                                    ->rows(3)
                                    ->maxLength(500)
                                    ->validationMessages([
                                        'max' => 'Deskripsi SEO tidak boleh lebih dari :max karakter.',
                                    ])
                                    ->helperText('Rekomendasi 150–160 karakter untuk snippet pratinjau mesin pencari.')
                                    ->placeholder('Deskripsi ringkas yang menarik klik pembaca pada hasil pencarian'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ]);
    }
}
