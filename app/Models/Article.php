<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMediaFiles;
use App\Support\HtmlSanitizer;
use App\Support\MediaUrl;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use CleansUpMediaFiles, HasFactory, SoftDeletes;

    /**
     * The attributes for the model.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'author_name' => 'Tim Gizera',
        'status' => 'draft',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'excerpt',
        'author_name',
        'thumbnail',
        'content',
        'status',
        'published_at',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'views' => 'integer',
        ];
    }

    /**
     * Get the category that owns the article.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', 'archived');
    }

    /**
     * Filter and rank articles by keyword relevance across title, excerpt, and content.
     */
    public function scopeSearch(Builder $query, string $keyword, string $sortDirection = 'desc'): Builder
    {
        $normalized = trim((string) preg_replace('/\s+/u', ' ', $keyword));

        if ($normalized === '') {
            return $query;
        }

        $lowerKeyword = mb_strtolower($normalized);
        $escapedKeyword = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $lowerKeyword);
        $likePattern = "%{$escapedKeyword}%";
        $direction = strtolower($sortDirection) === 'asc' ? 'asc' : 'desc';

        return $query
            ->where(function (Builder $subQuery) use ($likePattern): void {
                $subQuery->whereRaw("LOWER(title) LIKE ? ESCAPE '!'", [$likePattern])
                    ->orWhere(function (Builder $excerptQuery) use ($likePattern): void {
                        $excerptQuery->whereNotNull('excerpt')
                            ->whereRaw("LOWER(excerpt) LIKE ? ESCAPE '!'", [$likePattern]);
                    })
                    ->orWhereRaw("LOWER(content) LIKE ? ESCAPE '!'", [$likePattern]);
            })
            ->orderByRaw(
                "CASE
                    WHEN LOWER(title) = ? THEN 1
                    WHEN LOWER(title) LIKE ? ESCAPE '!' THEN 2
                    WHEN excerpt IS NOT NULL AND LOWER(excerpt) LIKE ? ESCAPE '!' THEN 3
                    WHEN LOWER(content) LIKE ? ESCAPE '!' THEN 4
                    ELSE 5
                END ASC",
                [$lowerKeyword, $likePattern, $likePattern, $likePattern]
            )
            ->orderBy('published_at', $direction);
    }

    /**
     * Get the resolved public URL of the thumbnail image.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        return MediaUrl::resolve($this->thumbnail);
    }

    /**
     * Sanitize HTML content before saving.
     */
    public function setContentAttribute(?string $value): void
    {
        $this->attributes['content'] = HtmlSanitizer::sanitize($value);
    }

    /**
     * Backward-compatible HTML sanitization method.
     */
    public static function sanitizeHtml(?string $html): ?string
    {
        return HtmlSanitizer::sanitize($html);
    }

    /**
     * @return array<string, string>
     */
    protected function mediaAttributes(): array
    {
        return [
            'thumbnail' => (string) config('media.thumbnail.disk', 'public'),
        ];
    }
}
