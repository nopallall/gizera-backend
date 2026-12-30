<?php

namespace App\Http\Resources\Api\V1;

use App\Models\CaseStudy;
use App\Support\MediaUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin CaseStudy */
class CaseStudyDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,

            'client_name' => $this->client_name,
            'location' => $this->location,
            'service_name' => $this->service_name,
            'result_metric' => $this->result_metric,

            'challenge' => $this->challenge,
            'approach' => $this->approach,
            'outcome' => $this->outcome,

            'metrics' => $this->metrics,
            'quote' => $this->quote,

            'thumbnail' => $this->thumbnail_url,
            'thumbnail_alt' => $this->thumbnail_alt,

            'published_at' => $this->published_at?->toISOString(),

            'seo_title' => $this->seo_title ?: $this->title,
            'seo_description' => $this->seo_description ?: $this->excerpt,
            'og_image' => MediaUrl::resolve($this->og_image) ?? $this->thumbnail_url,

            'industry' => $this->whenLoaded('industry', function () {
                return [
                    'id' => $this->industry->id,
                    'name' => $this->industry->name,
                    'slug' => $this->industry->slug,
                ];
            }),
        ];
    }
}
