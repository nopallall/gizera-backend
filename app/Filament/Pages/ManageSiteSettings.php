<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Closure;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property Schema $form
 */
class ManageSiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.manage-site-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::current();
        $socialLinks = is_array($settings->social_links) ? $settings->social_links : [];

        $this->form->fill([
            'company_name' => $settings->company_name,
            'phone' => $settings->phone,
            'email' => $settings->email,
            'address' => $settings->address,
            'whatsapp_number' => $settings->whatsapp_number,
            'copyright_text' => $settings->copyright_text,
            'social_links' => [
                'facebook' => [
                    'label' => $socialLinks['facebook']['label'] ?? 'Facebook',
                    'url' => $socialLinks['facebook']['url'] ?? null,
                ],
                'linkedin' => [
                    'label' => $socialLinks['linkedin']['label'] ?? 'LinkedIn',
                    'url' => $socialLinks['linkedin']['url'] ?? null,
                ],
                'instagram' => [
                    'label' => $socialLinks['instagram']['label'] ?? 'Instagram',
                    'url' => $socialLinks['instagram']['url'] ?? null,
                ],
                'twitter' => [
                    'label' => $socialLinks['twitter']['label'] ?? 'Twitter',
                    'url' => $socialLinks['twitter']['url'] ?? null,
                ],
            ],
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Informasi Perusahaan')
                    ->description('Identitas umum perusahaan yang ditampilkan pada situs.')
                    ->schema([
                        TextInput::make('company_name')
                            ->label('Nama Perusahaan')
                            ->maxLength(255)
                            ->placeholder('Gizera'),
                    ]),

                Section::make('Informasi Kontak')
                    ->description('Detail kontak resmi perusahaan untuk footer dan halaman kontak.')
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])
                            ->schema([
                                TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->maxLength(255)
                                    ->placeholder('contact@gizera.co.id'),
                                TextInput::make('phone')
                                    ->label('Nomor Telepon')
                                    ->maxLength(50)
                                    ->placeholder('+62 21 ...'),
                                TextInput::make('whatsapp_number')
                                    ->label('Nomor WhatsApp')
                                    ->maxLength(50)
                                    ->placeholder('62812...'),
                            ]),
                        Textarea::make('address')
                            ->label('Alamat Kantor')
                            ->rows(3)
                            ->maxLength(1000),
                    ]),

                Section::make('Pengaturan Footer')
                    ->description('Teks hak cipta yang ditampilkan pada bagian bawah halaman.')
                    ->schema([
                        TextInput::make('copyright_text')
                            ->label('Teks Copyright')
                            ->maxLength(255)
                            ->placeholder('© 2026 Gizera. Seluruh hak cipta dilindungi.'),
                    ]),

                Section::make('Social Media Links')
                    ->description('Tautan akun media sosial resmi perusahaan (gunakan URL http/https yang valid).')
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])
                            ->schema([
                                TextInput::make('social_links.facebook.label')
                                    ->label('Label Facebook')
                                    ->default('Facebook')
                                    ->maxLength(100),
                                TextInput::make('social_links.facebook.url')
                                    ->label('URL Facebook')
                                    ->url()
                                    ->maxLength(500)
                                    ->rule(static fn (): Closure => static::safeUrlRule())
                                    ->placeholder('https://facebook.com/...'),

                                TextInput::make('social_links.linkedin.label')
                                    ->label('Label LinkedIn')
                                    ->default('LinkedIn')
                                    ->maxLength(100),
                                TextInput::make('social_links.linkedin.url')
                                    ->label('URL LinkedIn')
                                    ->url()
                                    ->maxLength(500)
                                    ->rule(static fn (): Closure => static::safeUrlRule())
                                    ->placeholder('https://linkedin.com/company/...'),

                                TextInput::make('social_links.instagram.label')
                                    ->label('Label Instagram')
                                    ->default('Instagram')
                                    ->maxLength(100),
                                TextInput::make('social_links.instagram.url')
                                    ->label('URL Instagram')
                                    ->url()
                                    ->maxLength(500)
                                    ->rule(static fn (): Closure => static::safeUrlRule())
                                    ->placeholder('https://instagram.com/...'),

                                TextInput::make('social_links.twitter.label')
                                    ->label('Label Twitter')
                                    ->default('Twitter')
                                    ->maxLength(100),
                                TextInput::make('social_links.twitter.url')
                                    ->label('URL Twitter')
                                    ->url()
                                    ->maxLength(500)
                                    ->rule(static fn (): Closure => static::safeUrlRule())
                                    ->placeholder('https://twitter.com/...'),
                            ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $socialLinks = [];
        $platforms = [
            'facebook' => 'Facebook',
            'linkedin' => 'LinkedIn',
            'instagram' => 'Instagram',
            'twitter' => 'Twitter',
        ];

        foreach ($platforms as $key => $defaultLabel) {
            $url = $state['social_links'][$key]['url'] ?? null;
            $label = $state['social_links'][$key]['label'] ?? $defaultLabel;

            if (filled($url)) {
                $socialLinks[$key] = [
                    'label' => filled($label) ? trim((string) $label) : $defaultLabel,
                    'url' => trim((string) $url),
                ];
            }
        }

        $settings = SiteSetting::current();
        $settings->update([
            'company_name' => $state['company_name'] ?? null,
            'phone' => $state['phone'] ?? null,
            'email' => $state['email'] ?? null,
            'address' => $state['address'] ?? null,
            'whatsapp_number' => $state['whatsapp_number'] ?? null,
            'copyright_text' => $state['copyright_text'] ?? null,
            'social_links' => $socialLinks !== [] ? $socialLinks : null,
        ]);

        Notification::make()
            ->title('Pengaturan situs berhasil disimpan')
            ->success()
            ->send();
    }

    protected static function safeUrlRule(): Closure
    {
        return static function (string $attribute, mixed $value, Closure $fail): void {
            if (! SiteSetting::isSafeUrl(is_string($value) ? $value : null)) {
                $fail('URL harus menggunakan skema http:// atau https:// yang valid.');
            }
        };
    }
}
