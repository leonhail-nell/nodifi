<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;

class Facets extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'commercial' => LenderApplicant::collection(
                $this->resource->filter->isCommercial()->groupBy->type
            ),
            'consumer' => LenderApplicant::collection(
                $this->resource->filter->isConsumer()->groupBy->type
            ),
        ];
    }
}
