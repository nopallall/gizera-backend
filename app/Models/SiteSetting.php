<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use LogicException;

class SiteSetting extends Model
{
    public const string CACHE_KEY = 'site_settings.current';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company_name',
        'phone',
        'email',
        'address',
        'whatsapp_number',
        'copyright_text',
        'social_links',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (): void {
            if (static::query()->exists()) {
                throw new LogicException('Hanya satu record SiteSetting yang diizinkan.');
            }
        });

        static::saved(function (): void {
            static::clearCache();
        });

        static::deleted(function (): void {
            static::clearCache();
        });
    }

    /**
     * Retrieve the single site settings record, creating a default one if none exists.
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'company_name' => 'Gizera',
            'copyright_text' => '© 2026 Gizera. Seluruh hak cipta dilindungi.',
        ]);
    }

    /**
     * Convert the site settings into a serialization-safe public array.
     *
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        return [
            'company_name' => $this->company_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'whatsapp_number' => $this->whatsapp_number,
            'copyright_text' => $this->copyright_text,
            'social_links' => $this->social_links ?? [],
        ];
    }

    /**
     * Retrieve the cached site settings payload for public API responses.
     *
     * @return array<string, mixed>
     */
    public static function cached(): array
    {
        $cached = Cache::remember(self::CACHE_KEY, now()->addHours(24), function (): array {
            return static::current()->toPublicArray();
        });

        return is_array($cached) ? $cached : static::current()->toPublicArray();
    }

    /**
     * Clear the cached site settings.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Validate that a URL uses an allowed HTTP/HTTPS scheme.
     */
    public static function isSafeUrl(?string $url): bool
    {
        if (blank($url)) {
            return true;
        }

        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }
}
