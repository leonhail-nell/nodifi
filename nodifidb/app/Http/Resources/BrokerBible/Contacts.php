<?php

namespace App\Http\Resources\BrokerBible;

use App\Models\Central\LenderContact as LenderContactModel;
use App\Nodifi\Enum\Values\State;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class Contacts extends JsonResource
{
    public function toArray($request)
    {
        return [
            'Broker Support' => LenderContact::collection(
                $this->resource->filter->isBrokerSupport()
            ),
            'Customer Support' => LenderContact::collection(
                $this->resource->filter->isCustomerSupport()
            ),
            'Individual' => LenderContact::collection(
                $this->resource->filter->isIndividual()->groupBy('state')->mapWithKeys(function($items, $key) {
                    return [(string) Str::of(State::fromAbbreviation(Str::upper($key))) => $items];
                }))
        ];
    }
}
