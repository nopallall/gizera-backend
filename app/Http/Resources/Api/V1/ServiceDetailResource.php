<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Service */
class ServiceDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'tagline' => $this->tagline,
            'description' => $this->description,
            'icon' => $this->icon,
            'image' => $this->image_url,
            'image_position' => $this->image_position,
            'overview' => $this->overview ?? [],
            'scope' => $this->scope ?? [
                'intro' => '',
                'items' => [],
                'footer' => '',
            ],
            'approach' => $this->approach ?? [],
            'why_important' => $this->why_important ?? [],
            'results' => $this->results ?? [
                'intro' => '',
                'items' => [],
            ],
            'seo_title' => $this->seo_title ?: $this->title,
            'seo_description' => $this->seo_description ?: ($this->description ?: $this->tagline),
            'display_order' => $this->display_order,
            'is_featured' => $this->is_featured,
        ];
    }
}
