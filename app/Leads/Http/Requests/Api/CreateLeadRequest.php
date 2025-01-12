<?php

declare(strict_types=1);

namespace App\Leads\Http\Requests\Api;

use App\Leads\Data\LeadData;
use App\Rules\MobilePhone;
use Illuminate\Foundation\Http\FormRequest;

class CreateLeadRequest extends FormRequest
{
    /**
     * @return array <string, mixed>
     */
    public function rules(): array
    {
        return [
            'first_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],
            'last_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
            ],
            'mobile' => [
                'required',
                'string',
                new MobilePhone(),
            ],
            'postcode' => [
                'required',
                'numeric',
                'digits:4',
            ],
            'amount' => [
                'required',
                'numeric',
            ],
            'vehicle_make' => [
                'nullable',
                'sometimes',
                'string',
            ],
            'vehicle_model' => [
                'nullable',
                'sometimes',
                'string',
            ],
            'vehicle_type' => [
                'nullable',
                'sometimes',
                'string',
            ],
            'vehicle_year' => [
                'nullable',
                'sometimes',
                'numeric',
                'digits:4',
            ],
            'utm_content' => [
                'sometimes',
                'string',
            ],
            'utm_medium' => [
                'sometimes',
                'string',
            ],
            'utm_source' => [
                'sometimes',
                'string',
            ],
            'utm_campaign' => [
                'sometimes',
                'string',
            ],
        ];
    }

    public function dto(): LeadData
    {
        return LeadData::fromCreateLeadRequest($this);
    }
}
