<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;

class LenderFacet extends JsonResource
{
    public function toArray($request)
    {
        return [
            'applicant-type' => $this->applicant_type,
            'loan-type' => $this->loan_type,
            'name' => $this->name,
            'label' => $this->label(),
            'summary' => $this->summary,
        ];
    }

    public function label(): ?string
    {
        if ($this->type === 'asset-types') {
            return collect(explode("\n", $this->label))
                ->map(fn ($value) => trim($value))
                ->unique(fn ($label) => strtolower($label))
                ->sort()
                ->implode("\n");
        }

        return $this->label;
    }
}
