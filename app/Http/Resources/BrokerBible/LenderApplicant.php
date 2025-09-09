<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * @mixin \App\Models\Knowledge\LenderFacet
 */
class LenderApplicant extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'applicant-type' => $this->first()?->applicant_type,
            'name' => $this->first()?->name,
            'data' => LenderFacet::collection(
                $this->keyBy(fn ($facet) => Str::kebab(strtolower($facet->loan_type))) // @phpstan-ignore-line
            ),
        ];
    }
}
