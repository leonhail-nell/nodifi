<?php

declare(strict_types=1);

namespace App\ApplicationForms\Businesses\Requests;

use App\Enums\TrustType;
use App\Http\Requests\Concerns\Paginatable;
use App\Nodifi\Enum\Kinds\Business;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetApplicableOrganisationsRequest extends FormRequest
{
    use Paginatable;

    public function rules()
    {
        return [
            'entityName' => [
                'nullable',
                'string',
            ],
            'entityType' => [
                'nullable',
                new AcceptedEnum(Business::class),
            ],
            'abn' => [
                'nullable',
                'string',
            ],
            'acn' => [
                'nullable',
                'string',
            ],
            'trustType' => [
                'nullable',
                Rule::enum(TrustType::class),
            ],
            ...$this->paginationRules(),
        ];
    }
}
