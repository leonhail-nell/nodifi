<?php

namespace App\Http\Resources\BrokerBible;

use App\Models\Central\LenderContact as LenderContactModel;
use Illuminate\Http\Resources\Json\JsonResource;

class LenderContact extends JsonResource
{
    public function toArray($request)
    {
        return $this->map(
            fn (LenderContactModel $lenderContact) => $this->toLenderContact($lenderContact)
        )->toArray();
    }

    public function toLenderContact(LenderContactModel $data): array
    {
        return [
            'name' => $data->name,
            'phone' => $data->phone,
            'email' => $data->email,
            'position' => $data->position,
        ];
    }
}
