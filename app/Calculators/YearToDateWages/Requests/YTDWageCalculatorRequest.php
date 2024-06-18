<?php

declare(strict_types=1);

namespace App\Calculators\YearToDateWages\Requests;

use App\Calculators\YearToDateWages\Enums\Frequency;
use App\Calculators\YearToDateWages\Enums\Type;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rules\Enum;

class YTDWageCalculatorRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'frequency' => [
                'required',
                new Enum(Frequency::class),
            ],
            'type' => [
                'required',
                new Enum(Type::class),
            ],
            'financial_year_start' => [
                'required',
                'integer',
                'digits:4',
                'min:'.Date::now()->subYears(1)->year,
                'max:'.Date::now()->addYears(7)->year,
            ],
            'paid_to_date' => [
                'required',
                'date:Y-m-d',
            ],
            'income' => [
                'required',
                'numeric',
                'max:10000000',
            ],
            'mid_year_start_date' => [
                'nullable',
                'date:Y-m-d',
            ],
        ];
    }
}
