<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Knowledge\Lender
 */
class Lender extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'name' => $this->name,
            'logo' => $this->logo,
            'categories' => collect($this->categories ?: [])->filter()->keys(),
            'applicant-types' => collect($this->applicant_types ?: [])->sort()->values(),
            'loan-types' => collect($this->loan_types ?: [])->sort()->values(),
            'box-folder-id' => $this->box_folder_id ?? null,
            'facets' => $this->whenLoaded('facets', Facets::make($this->facets)),
            'contacts' => $this->whenLoaded('contacts', Contacts::make($this->contacts)),
            'tags' => json_decode($this->lmg_vertical),
        ];
    }
}
