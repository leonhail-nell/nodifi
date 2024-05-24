<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Requests;

use App\Enums\CommercialLending\ConductRating;
use App\Models\Application\Lender;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateEnquiryRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public const OTHER_LENDER_VALUE = 'other';

    public function rules()
    {
        $lenderRule = Rule::in(Lender::pluck('id')->add(static::OTHER_LENDER_VALUE));

        return [
            'questionBlock.initialRequirements' => [
                'nullable',
                'string',
            ],
            'questionBlock.customerBackground' => [
                'nullable',
                'string',
            ],
            'questionBlock.businessStrategy' => [
                'nullable',
                'string',
            ],
            'questionBlock.managementExperience' => [
                'nullable',
                'string',
            ],
            'questionBlock.numberOfEmployees' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'lendersBanking.primaryBank' => [
                'nullable',
                'array:label,value',
            ],
            'lendersBanking.primaryBank.value' => $lenderRule,
            'lendersBanking.otherLenders' => [
                'nullable',
                'array',
            ],
            'lendersBanking.otherLenders.*' => [
                'array:label,value',
            ],
            'lendersBanking.otherLenders.*.value' => $lenderRule,
            'lendersBanking.yearsWithPrimaryBank' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'lendersBanking.financialConduct' => [
                'nullable',
                new Enum(ConductRating::class),
            ],
            'lendersBanking.atoConduct' => [
                'nullable',
                new Enum(ConductRating::class),
            ],
        ];
    }
}
