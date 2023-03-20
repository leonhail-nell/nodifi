<?php

namespace App\Http\Resources\BrokerBible;

use App\Models\Central\LenderContact as LenderContactModel;
use Illuminate\Http\Resources\Json\JsonResource;

class LenderContact extends JsonResource
{
    public function toArray($request)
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
