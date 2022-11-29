<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;

class Facets extends JsonResource
{
    public function toArray($request)
    {
        return [
            'commercial' => LenderFacet::collection(
                $this->resource->filter->isCommercial()->keyBy->type
            ),
            'consumer' => LenderFacet::collection(
                $this->resource->filter->isConsumer()->keyBy->type
            ),
        ];
    }
}
