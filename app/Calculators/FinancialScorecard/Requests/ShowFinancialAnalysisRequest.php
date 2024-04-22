<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Requests;

use App\Calculators\Enums\CalculatorType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ShowFinancialAnalysisRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
        // TODO: I don't think this is working?
        // return $this->user()->can('view', $this->calculator?->analysis);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->calculator->type !== CalculatorType::FinancialScorecard) {
                    $validator->errors()->add(
                        'calculator',
                        vsprintf('Financial analysis is only applicable to calculators of type `%s`', [
                            CalculatorType::FinancialScorecard->value,
                        ])
                    );
                }
            },
        ];
    }
}
