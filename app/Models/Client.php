<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMediaFiles;
use App\Support\MediaUrl;
use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use CleansUpMediaFiles, HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'logo',
        'website_url',
        'display_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Client $client): void {
            if (filled($client->website_url) && ! SiteSetting::isSafeUrl($client->website_url)) {
                throw ValidationException::withMessages([
                    'website_url' => 'URL website harus menggunakan skema http:// atau https:// yang valid.',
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

    public function getLogoUrlAttribute(): ?string
    {
        return MediaUrl::resolve($this->logo);
    }

    /**
     * @return array<string, string>
     */
    protected function mediaAttributes(): array
    {
        return [
            'logo' => (string) config('media.logo.disk', 'public'),
        ];
    }
}
