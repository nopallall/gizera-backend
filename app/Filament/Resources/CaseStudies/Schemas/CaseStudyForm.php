<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use App\Filament\Forms\Components\ThumbnailUploadField;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CaseStudyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns([
                'default' => 1,
                'lg' => 3,
            ])
            ->components([
                // Main Column (2/3 width on desktop)
                Group::make()
                    ->schema([
                        // Section 1 — Informasi Utama
                        Section::make('Informasi Utama')
                            ->description('Identitas judul, slug tautan, dan ringkasan portofolio.')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Portofolio')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (string $operation, ?string $state, callable $set): void {
                                        if ($operation === 'create' && filled($state)) {
                                            $set('slug', Str::slug($state));
                                        }
                                    })
                                    ->placeholder('Contoh: Transformasi Digital Sistem Logistik...')
                                    ->columnSpanFull(),

                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Slug otomatis dibuat dari judul dan wajib unik.')
                                    ->columnSpanFull(),

                                Textarea::make('excerpt')
                                    ->label('Ringkasan Singkat')
                                    ->rows(3)
                                    ->placeholder('Deskripsi singkat ringkasan proyek untuk tampilan kartu preview...')
                                    ->columnSpanFull(),
                            ]),

                        // Section 2 — Klien, Industri & Layanan
                        Section::make('Informasi Klien, Industri & Layanan')
                            ->description('Profil mitra klien, klasifikasi industri, dan layanan teknologi yang diterapkan.')
                            ->schema([
                                Grid::make([
                                    'default' => 1,
                                    'md' => 2,
                                ])
                                    ->schema([
                                        TextInput::make('client_name')
                                            ->label('Nama Klien')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('Nama perusahaan klien'),

                                        TextInput::make('location')
                                            ->label('Lokasi')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('Kota, Negara (cth: Jakarta, Indonesia)'),

                                        Select::make('industry_id')
                                            ->label('Industri')
                                            ->relationship('industry', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required(),

                                        TextInput::make('service_name')
                                            ->label('Layanan')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('cth: Enterprise System Development'),
                                    ]),

                                TextInput::make('result_metric')
                                    ->label('Highlight Hasil')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Pencapaian utama (cth: Efisiensi operasional naik 60%)')
                                    ->columnSpanFull(),
                            ]),

                        // Section 3 — Narasi Portofolio (Challenge, Approach, Outcome)
                        Section::make('Narasi Portofolio')
                            ->description('Penjelasan terperinci mengenai tantangan proyek, pendekatan solusi teknologi Gizera, dan hasil implementasi.')
                            ->schema([
                                RichEditor::make('challenge')
                                    ->label('Tantangan (Challenge)')
                                    ->required()
                                    ->toolbarButtons([
                                        'blockquote',
                                        'bold',
                                        'bulletList',
                                        'codeBlock',
                                        'h2',
                                        'h3',
                                        'italic',
                                        'link',
                                        'orderedList',
                                        'redo',
                                        'strike',
                                        'underline',
                                        'undo',
                                    ])
                                    ->columnSpanFull(),

                                RichEditor::make('approach')
                                    ->label('Pendekatan Solusi (Approach)')
                                    ->required()
                                    ->toolbarButtons([
                                        'blockquote',
                                        'bold',
                                        'bulletList',
                                        'codeBlock',
                                        'h2',
                                        'h3',
                                        'italic',
                                        'link',
                                        'orderedList',
                                        'redo',
                                        'strike',
                                        'underline',
                                        'undo',
                                    ])
                                    ->columnSpanFull(),

                                RichEditor::make('outcome')
                                    ->label('Hasil & Dampak (Outcome)')
                                    ->required()
                                    ->toolbarButtons([
                                        'blockquote',
                                        'bold',
                                        'bulletList',
                                        'codeBlock',
                                        'h2',
                                        'h3',
                                        'italic',
                                        'link',
                                        'orderedList',
                                        'redo',
                                        'strike',
                                        'underline',
                                        'undo',
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        // Section 4 — Metrik Keberhasilan & Testimoni
                        Section::make('Metrik Keberhasilan & Testimoni')
                            ->description('Tepat 3 indikator kuantitatif keberhasilan proyek dan kutipan kepuasan klien.')
                            ->schema([
                                Repeater::make('metrics')
                                    ->label('3 Metrik Utama Keberhasilan')
                                    ->schema([
                                        TextInput::make('value')
                                            ->label('Nilai / Angka')
                                            ->required()
                                            ->trim()
                                            ->maxLength(100)
                                            ->placeholder('cth: 99.9% atau 3x'),

                                        TextInput::make('label')
                                            ->label('Keterangan Metrik')
                                            ->required()
                                            ->trim()
                                            ->maxLength(255)
                                            ->placeholder('cth: Uptime operasional tercapai'),
                                    ])
                                    ->columns(2)
                                    ->defaultItems(3)
                                    ->minItems(3)
                                    ->maxItems(3)
                                    ->reorderable(false)
                                    ->addable(false)
                                    ->deletable(false)
                                    ->columnSpanFull(),

                                Textarea::make('quote.text')
                                    ->label('Kutipan Testimoni Klien')
                                    ->rows(3)
                                    ->placeholder('Kutipan dari klien mengenai kerja sama dengan Gizera...')
                                    ->columnSpanFull(),

                                Grid::make([
                                    'default' => 1,
                                    'md' => 2,
                                ])
                                    ->schema([
                                        TextInput::make('quote.name')
                                            ->label('Nama Pemberi Testimoni')
                                            ->placeholder('cth: Budi Santoso'),

                                        TextInput::make('quote.position')
                                            ->label('Jabatan & Perusahaan')
                                            ->placeholder('cth: CTO, PT Solusi Prima'),
                                    ]),
                            ]),
                    ])
                    ->columnSpan([
                        'default' => 1,
                        'lg' => 2,
                    ]),

                // Sidebar Column (1/3 width on desktop)
                Group::make()
                    ->schema([
                        // Section: Pengaturan Publikasi
                        Section::make('Pengaturan Publikasi')
                            ->description('Status rilis dan jadwal rilis.')
                            ->schema([
                                Select::make('status')
                                    ->label('Status Publikasi')
                                    ->options([
                                        'draft' => 'Draft',
                                        'scheduled' => 'Terjadwal (Scheduled)',
                                        'published' => 'Dipublikasikan (Published)',
                                        'archived' => 'Diarsipkan (Archived)',
                                    ])
                                    ->default('draft')
                                    ->required()
                                    ->native(false)
                                    ->live(),

                                DateTimePicker::make('published_at')
                                    ->label('Waktu Publikasi')
                                    ->native(false)
                                    ->seconds(false)
                                    ->required(fn (callable $get): bool => in_array(
                                        $get('status'),
                                        ['scheduled', 'published'],
                                        true
                                    ))
                                    ->helperText('Wajib jika status Terjadwal atau Dipublikasikan.'),
                            ]),

                        // Section: Thumbnail & Media
                        Section::make('Gambar Thumbnail')
                            ->description('Sampul visual portofolio.')
                            ->schema([
                                ThumbnailUploadField::make('case-studies'),

                                TextInput::make('thumbnail_alt')
                                    ->label('Alt Text Gambar')
                                    ->maxLength(255)
                                    ->placeholder('Deskripsi gambar untuk aksesibilitas'),
                            ]),

                        // Section: SEO Metadata
                        Section::make('Optimasi SEO')
                            ->description('Metadata mesin pencari dan open graph.')
                            ->collapsed()
                            ->schema([
                                TextInput::make('seo_title')
                                    ->label('SEO Title')
                                    ->maxLength(255)
                                    ->placeholder('Judul pada hasil pencarian'),

                                Textarea::make('seo_description')
                                    ->label('SEO Description')
                                    ->rows(3)
                                    ->placeholder('Deskripsi ringkas snippet pencarian'),

                                FileUpload::make('og_image')
                                    ->label('Open Graph Image')
                                    ->image()
                                    ->imagePreviewHeight('180')
                                    ->openable()
                                    ->downloadable()
                                    ->disk('public')
                                    ->directory('case-studies/og')
                                    ->visibility('public')
                                    ->maxSize((int) config('media.thumbnail.max_size_kb', 5120))
                                    ->acceptedFileTypes((array) config('media.thumbnail.accepted_mimes', ['image/jpeg', 'image/png', 'image/webp'])),
                            ]),
                    ])
                    ->columnSpan([
                        'default' => 1,
                        'lg' => 1,
                    ]),
            ]);
    }
}
