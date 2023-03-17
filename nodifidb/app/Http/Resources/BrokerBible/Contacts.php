<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;

class Contacts extends JsonResource
{
    public function toArray($request)
    {
        return [
            'business' => LenderContact::collection(
                $this->resource->groupBy->type
            ),
            'individual' => LenderContact::collection(
                $this->resource->groupBy->state
            ),
        ];
    }
}
