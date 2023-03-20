<?php

namespace App\Http\Resources\BrokerBible;

use App\Http\Helpers\Boxapi\BoxAppUser;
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
            'box-folder-id' => $this->box_folder_id ?? null,
            'box-token' => $this->box_folder_id ? app(BoxAppUser::class)->get_token() : null,
            'facets' => $this->whenLoaded('facets', Facets::make($this->facets)),
            'contacts' => $this->whenLoaded('contacts', Contacts::make($this->contacts)),
        ];
    }
}
