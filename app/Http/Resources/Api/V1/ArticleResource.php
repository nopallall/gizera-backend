<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Article;
use App\Support\SearchExcerptGenerator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Article
 */
class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $search = $request->routeIs('api.v1.articles.index')
            ? trim((string) $request->query('search', ''))
            : '';
        $excerpt = $search !== ''
            ? SearchExcerptGenerator::generate($this->excerpt, $this->content, $search)
            : $this->excerpt;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $excerpt,
            'author_name' => $this->author_name,
            'views' => $this->views,
            'thumbnail' => $this->thumbnail_url,
            'published_at' => $this->published_at?->toISOString(),
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'slug' => $this->category->slug,
                ];
            }),
        ];
    }
}
