<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Enums\TrustType;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveOrganisationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'duplicatesChecked' => [
                'nullable',
                'boolean',
            ],
            'entityType' => [
                'required',
                new AcceptedEnum(Kinds\Business::class),
            ],
            'trustType' => [
                'required_if:entityType,'.Kinds\Business::trust()->value,
                'nullable',
                Rule::enum(TrustType::class),
            ],
            'abn' => [
                'nullable',
                'string',
                'size:11',
            ],
            'acn' => [
                'nullable',
                'string',
                'size:9',
            ],
            'legalName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'businessName' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
