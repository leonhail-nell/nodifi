<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Requests;

use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class CreateOrUpdateBusinessIncomeRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules(): array
    {
        return [
            'incomeVerificationMethod' => [
                'nullable',
                new AcceptedEnum(IncomeVerificationMethod::class),
            ],
            'reportingPeriod' => [
                'nullable',
                new AcceptedEnum(ReportingPeriod::class),
            ],
            'revenue' => [
                'nullable',
                'numeric',
            ],
            'depreciation' => [
                'nullable',
                'numeric',
            ],
            'profitBeforeTaxAnnual' => [
                'nullable',
                'numeric',
            ],
        ];
    }
}
