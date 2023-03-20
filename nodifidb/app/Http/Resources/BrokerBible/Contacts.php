<?php

namespace App\Http\Resources\BrokerBible;

use App\Models\Central\LenderContact as LenderContactModel;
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
                collect($this->resource->filter->isIndividual()->map(function (LenderContactModel $lender) {
                    return $lender->perStates();
                })->reduce(function ($carry, $item) {
                    return array_reduce(array_keys($item->toArray()), function ($carry, $key) use ($item) {
                        $carry[$key] ??= collect();
                        $carry[$key]->push($item[$key]);
        
                        return $carry;
                    }, $carry);
                }))
            ),
        ];
    }
}
