<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use App\Enums\Leads;
use App\Enums\ProductType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEnquirySummaryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'leadPurpose' => [
                'nullable',
                Rule::enum(Leads\Purpose::class),
            ],
            'enquiryAmount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'loanType' => [
                'nullable',
                Rule::enum(ProductType::class),
            ],
            'bestTimeToContact' => [
                'nullable',
                Rule::enum(Leads\BestTimeToContact::class),
            ],
            'numberOfAttempts' => [
                'required',
                'integer',
                'min:0',
            ],
        ];
    }
}
