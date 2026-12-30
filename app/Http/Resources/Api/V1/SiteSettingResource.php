<?php

namespace App\Http\Resources\Api\V1;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin SiteSetting */
class SiteSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if ($this->resource instanceof SiteSetting) {
            return $this->resource->toPublicArray();
        }

        return [
            'company_name' => data_get($this->resource, 'company_name'),
            'phone' => data_get($this->resource, 'phone'),
            'email' => data_get($this->resource, 'email'),
            'address' => data_get($this->resource, 'address'),
            'whatsapp_number' => data_get($this->resource, 'whatsapp_number'),
            'copyright_text' => data_get($this->resource, 'copyright_text'),
            'social_links' => data_get($this->resource, 'social_links') ?? [],
        ];
    }
}
