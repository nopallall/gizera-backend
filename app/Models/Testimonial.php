<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMediaFiles;
use App\Support\MediaUrl;
use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use CleansUpMediaFiles, HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'quote',
        'name',
        'role',
        'company',
        'avatar',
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

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order', 'asc');
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return MediaUrl::resolve($this->avatar);
    }

    /**
     * @return array<string, string>
     */
    protected function mediaAttributes(): array
    {
        return [
            'avatar' => (string) config('media.avatar.disk', 'public'),
        ];
    }
}
