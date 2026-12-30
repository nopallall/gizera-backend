<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMediaFiles;
use App\Support\HtmlSanitizer;
use App\Support\MediaUrl;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use CleansUpMediaFiles, HasFactory, SoftDeletes;

    /**
     * Allowed icon keys mapped to human-readable labels.
     *
     * @var array<string, string>
     */
    public const array ICON_OPTIONS = [
        'consulting' => 'Consulting (Konsultan IT)',
        'digital' => 'Digital (Transformasi Digital)',
        'human-capital' => 'Human Capital & Alih Daya',
        'software' => 'Software (Spesialis Perangkat Lunak)',
        'infrastructure' => 'Infrastructure (Infrastruktur & Jaringan)',
        'system' => 'System (Audit Sistem & Keamanan)',
        'strategy' => 'Strategy (Strategi & Tata Kelola)',
    ];

    /**
     * Allowed preset object-position values for service images.
     *
     * @var array<string, string>
     */
    public const array IMAGE_POSITION_OPTIONS = [
        '50% 50%' => 'Tengah (50% 50%)',
        'center center' => 'Center Center',
        'top center' => 'Atas Tengah (top center)',
        'bottom center' => 'Bawah Tengah (bottom center)',
        'left center' => 'Kiri Tengah (left center)',
        'right center' => 'Kanan Tengah (right center)',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'tagline',
        'description',
        'icon',
        'image',
        'image_position',
        'overview',
        'scope',
        'approach',
        'why_important',
        'results',
        'seo_title',
        'seo_description',
        'display_order',
        'is_featured',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'overview' => 'array',
            'scope' => 'array',
            'approach' => 'array',
            'why_important' => 'array',
            'results' => 'array',
            'display_order' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Service $service): void {
            if ($service->icon !== null && $service->icon !== '' && ! array_key_exists($service->icon, self::ICON_OPTIONS)) {
                throw ValidationException::withMessages([
                    'icon' => 'Icon key tidak valid. Pilih dari daftar icon yang diizinkan.',
                ]);
            }

            if ($service->image_position !== null && $service->image_position !== '' && ! self::isValidImagePosition($service->image_position)) {
                throw ValidationException::withMessages([
                    'image_position' => 'Posisi gambar harus berupa nilai object-position yang valid (misalnya: 50% 50%, center center, top center).',
                ]);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order', 'asc');
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaUrl::resolve($this->image);
    }

    public function setDescriptionAttribute(?string $value): void
    {
        $this->attributes['description'] = HtmlSanitizer::sanitize($value);
    }

    /**
     * Validate CSS object-position value without allowing arbitrary CSS.
     */
    public static function isValidImagePosition(?string $value): bool
    {
        if (blank($value)) {
            return true;
        }

        $trimmed = trim($value);

        if (preg_match('/^(?:left|center|right|top|bottom)$/', $trimmed) === 1) {
            return true;
        }

        if (preg_match('/^(?:left|center|right|100%|[1-9]?\d%)\s+(?:top|center|bottom|100%|[1-9]?\d%)$/', $trimmed) === 1) {
            return true;
        }

        return false;
    }

    /**
     * @return array<string, string>
     */
    protected function mediaAttributes(): array
    {
        return [
            'image' => (string) config('media.thumbnail.disk', 'public'),
        ];
    }
}
