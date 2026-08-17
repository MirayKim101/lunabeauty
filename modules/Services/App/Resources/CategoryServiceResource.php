<?php

namespace Modules\Services\App\Resources;

use Galtsevt\LaravelSeo\App\Resources\SeoResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use Modules\Services\App\Models\Service;
use Modules\Storage\App\Resources\ImageResource;

class CategoryServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this['id'],
            'name' => $this['name'],
            'alias' => $this['alias'],
            'description' => $this['description'],
            'seo' => new SeoResource($this->whenLoaded(relationship: 'seo')),
            'image' => $this->resource->image() ? new ImageResource($this->resource->image()) : null,
            'sort' => $this['sort'],
            'services' => $this['services_count']
        ];
    }
}
