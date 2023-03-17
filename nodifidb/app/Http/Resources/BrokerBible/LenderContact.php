<?php

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Central\LenderContact as LenderContactModel;
use App\Http\Resources\BrokerBible\DataTransferObject\LenderContact as LenderContactDTO;

class LenderContact extends JsonResource
{
    public function toArray($request)
    {
        return $this->map(
            fn (LenderContactModel $lenderContact) => $this->toLenderContact($lenderContact)
        )->toArray();
    }

    public function toLenderContact(LenderContactModel $data): LenderContactDTO
    {
        return new LenderContactDTO([
            'name' => $data->name,
            'phone' => $data->phone,
            'email' => $data->email,
            'position' => $data->position,
        ]);
    }
}
