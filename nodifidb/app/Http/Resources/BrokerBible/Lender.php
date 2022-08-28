<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;

class Lender extends JsonResource
{
    public function toArray($request)
    {
        return [
            'name' => $this->name,
            'logo' => $this->logo,
            'categories' => collect($this->categories ?: [])->filter()->keys(),
            'applicant-types' => collect($this->applicant_types ?: [])->sort()->values(),
            'loan-types' => collect($this->loan_types ?: [])->sort()->values(),
            'facets' => LenderFacet::collection(
                $this->whenLoaded('facets')->keyBy->type ?? []
            ),
        ];
    }
}
