<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Application\Application
 */
class Application extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->guid,
            'name' => $this->applicationName(),
            'links' => [
                'self' => route('api:v1:applications.read', $this->resource),
            ],
        ];
    }
}
