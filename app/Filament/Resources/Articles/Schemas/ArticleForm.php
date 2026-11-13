<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Models\Article;
use App\Models\Category;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])
                    ->schema([
                        // Main Column: Konten Utama & SEO (2/3 lebar layout pada layar besar)
                        Group::make()
                            ->schema([
                                // Section 1 — Informasi Artikel
                                Section::make('Informasi Artikel')
                                    ->description('Informasi utama, taksonomi kategori, dan identitas penulis artikel.')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Judul Artikel')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (string $operation, ?string $state, callable $set): void {
                                                if ($operation === 'create' && filled($state)) {
                                                    $set('slug', Str::slug($state));
                                                }
                                            })
                                            ->validationMessages([
                                                'required' => 'Judul artikel wajib diisi.',
                                                'max' => 'Judul artikel tidak boleh lebih dari :max karakter.',
                                            ])
                                            ->placeholder('Masukkan judul artikel wawasan yang menarik...')
                                            ->columnSpanFull(),

                                        TextInput::make('slug')
                                            ->label('Slug URL')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(Article::class, 'slug', ignoreRecord: true)
                                            ->validationMessages([
                                                'required' => 'Slug URL artikel wajib diisi.',
                                                'unique' => 'Slug URL ini sudah digunakan oleh artikel lain (termasuk artikel yang sudah diarsipkan/dihapus).',
                                                'max' => 'Slug URL tidak boleh lebih dari :max karakter.',
                                            ])
                                            ->helperText('Slug URL otomatis dibuat dari judul artikel dan wajib unik pada seluruh sistem.')
                                            ->placeholder('judul-artikel-otomatis')
                                            ->columnSpanFull(),

                                        Grid::make([
                                            'default' => 1,
                                            'md' => 2,
                                        ])
                                            ->schema([
                                                Select::make('category_id')
                                                    ->label('Kategori Artikel')
                                                    ->relationship('category', 'name')
                                                    ->searchable()
                                                    ->preload()
                                                    ->required()
                                                    ->native(false)
                                                    ->validationMessages([
                                                        'required' => 'Kategori artikel wajib dipilih.',
                                                        'exists' => 'Kategori yang dipilih tidak valid.',
                                                    ])
                                                    ->createOptionForm([
                                                        TextInput::make('name')
                                                            ->label('Nama Kategori')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                                                        TextInput::make('slug')
                                                            ->label('Slug')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->unique(Category::class, 'slug'),
                                                    ]),

                                                TextInput::make('author_name')
                                                    ->label('Nama Penulis')
                                                    ->default('Tim Gizera')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->validationMessages([
                                                        'required' => 'Nama penulis wajib diisi.',
                                                        'max' => 'Nama penulis tidak boleh lebih dari :max karakter.',
                                                    ])
                                                    ->placeholder('Tim Gizera'),
                                            ]),

                                        Textarea::make('excerpt')
                                            ->label('Ringkasan Singkat (Excerpt)')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->validationMessages([
                                                'max' => 'Ringkasan tidak boleh lebih dari :max karakter.',
                                            ])
                                            ->helperText('Ringkasan singkat artikel untuk preview pada kartu artikel frontend (maksimal 500 karakter).')
                                            ->placeholder('Tuliskan rangkuman menarik dari artikel ini...')
                                            ->columnSpanFull(),
                                    ]),

                                // Section 2 — Konten Artikel
                                Section::make('Konten Artikel')
                                    ->description('Isi mendalam artikel wawasan lengkap dengan pemformatan kaya.')
                                    ->schema([
                                        RichEditor::make('content')
                                            ->label('Isi Lengkap Artikel')
                                            ->required()
                                            ->fileAttachmentsDirectory('articles/content-attachments')
                                            ->fileAttachmentsDisk('public')
                                            ->fileAttachmentsVisibility('public')
                                            ->validationMessages([
                                                'required' => 'Isi artikel wajib diisi.',
                                            ])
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
                                            ->placeholder('Tuliskan konten artikel secara komprehensif di sini...')
                                            ->columnSpanFull(),
                                    ]),

                                // Section 5 — Optimasi Mesin Pencari (SEO)
                                Section::make('Optimasi Mesin Pencari (SEO)')
                                    ->description('Metadata untuk meningkatkan visibilitas artikel pada mesin pencari Google.')
                                    ->collapsed()
                                    ->schema([
                                        TextInput::make('seo_title')
                                            ->label('Judul SEO (Meta Title)')
                                            ->maxLength(255)
                                            ->helperText('Rekomendasi 50–60 karakter untuk hasil optimal di Google.')
                                            ->placeholder('Judul khusus tampilan hasil pencarian Google'),

                                        Textarea::make('seo_description')
                                            ->label('Deskripsi SEO (Meta Description)')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->helperText('Rekomendasi 150–160 karakter untuk snippet pratinjau mesin pencari.')
                                            ->placeholder('Deskripsi ringkas yang menarik klik pembaca pada hasil pencarian'),
                                    ]),
                            ])
                            ->columnSpan(['lg' => 2]),

                        // Sidebar Column: Publikasi & Thumbnail (1/3 lebar layout pada layar besar)
                        Group::make()
                            ->schema([
                                // Section 4 — Publikasi
                                Section::make('Publikasi')
                                    ->description('Pengaturan status dan jadwal rilis artikel.')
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
                                            ->live()
                                            ->validationMessages([
                                                'required' => 'Status publikasi wajib dipilih.',
                                            ])
                                            ->helperText('Pilih status publikasi artikel.'),

                                        DateTimePicker::make('published_at')
                                            ->label('Waktu Publikasi')
                                            ->native(false)
                                            ->seconds(false)
                                            ->required(fn ($get): bool => in_array($get('status'), ['scheduled', 'published']))
                                            ->visible(fn ($get): bool => in_array($get('status'), ['scheduled', 'published']))
                                            ->validationMessages([
                                                'required' => 'Waktu publikasi wajib ditentukan jika status artikel Terjadwal atau Dipublikasikan.',
                                            ])
                                            ->helperText('Wajib ditentukan jika status publikasi adalah Terjadwal atau Dipublikasikan.'),
                                    ]),

                                // Section 3 — Gambar Thumbnail
                                Section::make('Gambar Thumbnail')
                                    ->description('Unggah gambar sampul artikel.')
                                    ->schema([
                                        FileUpload::make('thumbnail')
                                            ->label('Thumbnail Utama')
                                            ->image()
                                            ->imageEditor()
                                            ->imageEditorAspectRatios([
                                                null,
                                                '16:9',
                                                '4:3',
                                                '1:1',
                                            ])
                                            ->imagePreviewHeight('220')
                                            ->openable()
                                            ->downloadable()
                                            ->directory('articles/thumbnails')
                                            ->disk('public')
                                            ->visibility('public')
                                            ->maxSize(2048)
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->validationMessages([
                                                'image' => 'File thumbnail harus berupa gambar.',
                                                'max' => 'Ukuran thumbnail maksimal 2MB.',
                                            ])
                                            ->helperText('Format yang didukung: JPG, PNG, WEBP. Ukuran maksimal: 2MB.')
                                            ->getUploadedFileUsing(static function (FileUpload $component, string $file, string|array|null $storedFileNames): ?array {
                                                $storage = $component->getDisk();

                                                $size = 0;
                                                $type = null;

                                                try {
                                                    if ($storage->exists($file)) {
                                                        $size = $storage->size($file);
                                                        $type = $storage->mimeType($file);
                                                    }
                                                } catch (\Throwable) {
                                                    // File may be on disk without metadata lookup support
                                                }

                                                // Generate dynamic same-origin URL matching current host & scheme to prevent CORS loading spinner
                                                $url = asset('storage/'.ltrim($file, '/'));

                                                return [
                                                    'name' => ($component->isMultiple() ? ($storedFileNames[$file] ?? null) : $storedFileNames) ?? basename($file),
                                                    'size' => $size,
                                                    'type' => $type,
                                                    'url' => $url,
                                                ];
                                            }),
                                    ]),
                            ])
                            ->columnSpan(['lg' => 1]),
                    ]),
            ]);
    }
}
