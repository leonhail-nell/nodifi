<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Requests;

use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class CreateOrUpdateBusinessIncomeRequest extends FormRequest
{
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
