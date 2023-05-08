<?php

namespace App\Http\Resources\BrokerBible;

use App\Nodifi\Enum\Values\State;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class Contacts extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'Broker Support' => LenderContact::collection(
                $this->resource->filter->isBrokerSupport()
            ),
            'Customer Support' => LenderContact::collection(
                $this->resource->filter->isCustomerSupport()
            ),
            'Individual' => $this->resource->filter->isIndividual()->groupBy->state->mapWithKeys(function ($items, $key) {
                return [$key == 'National' ? $key : (string) State::fromAbbreviation(Str::upper($key)) => LenderContact::collection($items)];
            }),
        ];
    }
}
