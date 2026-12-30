<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CaseStudyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Utama')
                    ->schema([
                        TextEntry::make('title')
                            ->label('Judul Portofolio'),

                        TextEntry::make('slug')
                            ->label('Slug'),

                        TextEntry::make('industry.name')
                            ->label('Industri'),

                        TextEntry::make('client_name')
                            ->label('Nama Klien'),

                        TextEntry::make('location')
                            ->label('Lokasi'),

                        TextEntry::make('service_name')
                            ->label('Layanan'),

                        TextEntry::make('result_metric')
                            ->label('Highlight Hasil'),

                        TextEntry::make('excerpt')
                            ->label('Ringkasan')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Detail Portofolio')
                    ->schema([
                        TextEntry::make('challenge')
                            ->label('Challenge')
                            ->html()
                            ->columnSpanFull(),

                        TextEntry::make('approach')
                            ->label('Approach')
                            ->html()
                            ->columnSpanFull(),

                        TextEntry::make('outcome')
                            ->label('Outcome')
                            ->html()
                            ->columnSpanFull(),
                    ]),

                Section::make('Metrik Keberhasilan')
                    ->schema([
                        RepeatableEntry::make('metrics')
                            ->label('Metrics')
                            ->schema([
                                TextEntry::make('value')
                                    ->label('Nilai'),

                                TextEntry::make('label')
                                    ->label('Keterangan'),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Testimoni Klien')
                    ->schema([
                        TextEntry::make('quote.text')
                            ->label('Kutipan')
                            ->placeholder('Tidak ada testimoni'),

                        TextEntry::make('quote.name')
                            ->label('Nama')
                            ->placeholder('-'),

                        TextEntry::make('quote.position')
                            ->label('Jabatan')
                            ->placeholder('-'),
                    ])
                    ->columns(2),

                Section::make('Thumbnail')
                    ->schema([
                        ImageEntry::make('thumbnail')
                            ->label('Gambar Thumbnail')
                            ->disk('public'),

                        TextEntry::make('thumbnail_alt')
                            ->label('Alt Text'),
                    ])
                    ->columns(2),

                Section::make('SEO')
                    ->schema([
                        TextEntry::make('seo_title')
                            ->label('SEO Title')
                            ->placeholder('-'),

                        TextEntry::make('seo_description')
                            ->label('SEO Description')
                            ->placeholder('-'),

                        ImageEntry::make('og_image')
                            ->label('Open Graph Image')
                            ->disk('public'),
                    ])
                    ->columns(2),

                Section::make('Informasi Publikasi')
                    ->schema([
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'draft' => 'gray',
                                'scheduled' => 'warning',
                                'published' => 'success',
                                'archived' => 'danger',
                                default => 'gray',
                            }),

                        TextEntry::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->dateTime('d M Y H:i')
                            ->placeholder('Belum dijadwalkan'),

                        TextEntry::make('created_at')
                            ->label('Dibuat')
                            ->dateTime('d M Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d M Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }
}
