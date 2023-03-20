<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;

class Contacts extends JsonResource
{
    public function toArray($request)
    {
        return [
            'Broker Support' => LenderContact::make(
                $this->resource->filter->isBrokerSupport()
            ),
            'Customer Support' => LenderContact::make(
                $this->resource->filter->isCustomerSupport()
            ),
            'Individual' => LenderContact::collection(
                $this->resource->filter->isCustomerSupport()->groupBy->state
            ),
        ];
    }
}
