<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Requests;

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetReferralHubsRequest extends FormRequest implements HasOpenApiSchema, HasPagination
{
    use Paginatable;
    use ResolvesOpenApiParameters;

    public function rules(): array
    {
        return [
            ...$this->paginationRules(),
            'loan_type' => [
                'nullable',
                Rule::enum(ReferralHubLoanType::class),
            ],
            'has_agreement' => [
                'nullable',
                'in:true,false',
            ],
            'loan_types' => [
                'sometimes',
                'array',
            ],
            'loan_types.*' => [
                'nullable',
                Rule::enum(ReferralHubLoanType::class),
            ],
            'name' => [
                'nullable',
                'string',
            ],
            'supports_co_pilot' => [
                'nullable',
                'in:true,false',
            ],
        ];
    }
}
