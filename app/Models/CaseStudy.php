<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMediaFiles;
use App\Support\HtmlSanitizer;
use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CaseStudy extends Model
{
    use CleansUpMediaFiles, HasFactory, SoftDeletes;

    protected $fillable = [
        'industry_id',
        'title',
        'slug',
        'client_name',
        'location',
        'service_name',
        'result_metric',
        'excerpt',
        'challenge',
        'approach',
        'outcome',
        'metrics',
        'quote',
        'thumbnail',
        'thumbnail_alt',
        'seo_title',
        'seo_description',
        'og_image',
        'status',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'metrics' => 'array',
            'quote' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope untuk Case Study yang sudah layak ditampilkan publik.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Get the resolved public URL of the thumbnail image.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        return MediaUrl::resolve($this->thumbnail);
    }

    public function setChallengeAttribute(?string $value): void
    {
        $this->attributes['challenge'] = HtmlSanitizer::sanitize($value);
    }

    public function setApproachAttribute(?string $value): void
    {
        $this->attributes['approach'] = HtmlSanitizer::sanitize($value);
    }

    public function setOutcomeAttribute(?string $value): void
    {
        $this->attributes['outcome'] = HtmlSanitizer::sanitize($value);
    }

    /**
     * @return array<string, string>
     */
    protected function mediaAttributes(): array
    {
        $disk = (string) config('media.thumbnail.disk', 'public');

        return [
            'thumbnail' => $disk,
            'og_image' => $disk,
        ];
    }
}
