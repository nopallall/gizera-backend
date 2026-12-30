<?php

namespace App\Http\Resources\Api\V1;

use App\Models\CaseStudy;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin CaseStudy */
class CaseStudyResource extends JsonResource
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
            'thumbnail' => $this->thumbnail_url,
            'thumbnail_alt' => $this->thumbnail_alt,
            'published_at' => $this->published_at?->toISOString(),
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
