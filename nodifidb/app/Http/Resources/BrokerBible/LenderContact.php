<?php

namespace App\Http\Resources\BrokerBible;

use App\Models\Central\LenderContact as LenderContactModel;
use Illuminate\Http\Resources\Json\JsonResource;

class LenderContact extends JsonResource
{
    public function toArray($request)
    {
        return $this->map(
            fn (LenderContactModel $lenderContact) => [
                'name' => $lenderContact->name,
                'phone' => $lenderContact->phone,
                'email' => $lenderContact->email,
                'position' => $lenderContact->position,
            ]
        )->toArray();
    }
}
