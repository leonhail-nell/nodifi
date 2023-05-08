<?php

namespace App\Http\Resources\Lenders;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Application\Connector
 */
class Connector extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => (string) $this->id,
            'type' => $this->type?->slug,
            'owner-user-id' => (string) $this->owner_user_id,
        ];
    }
}
