<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Knowledge\LenderContact
 */
class LenderContact extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'email' => $this->email,
            'phone' => $this->phone,
            'position' => $this->position,
        ];
    }
}
