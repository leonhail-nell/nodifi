<?php

namespace App\Http\Resources\Lenders;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Application\ConnectorType
 */
class ConnectorType extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => (string) $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'slug' => $this->slug,
        ];
    }
}
