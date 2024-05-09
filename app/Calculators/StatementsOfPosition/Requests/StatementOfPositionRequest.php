<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Requests;

use App\Calculators\StatementsOfPosition\Data\AssetCategory;
use App\Calculators\StatementsOfPosition\Data\LiabilityCategory;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StatementOfPositionRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'nullable',
                'string',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'assets' => [
                'array',
            ],
            'assets.*.description' => [
                'required',
                'string',
            ],
            'assets.*.category' => [
                'required',
                Rule::enum(AssetCategory::class),
            ],
            'assets.*.amount' => [
                'required',
                'numeric',
                'min:0',
            ],
            'liabilities' => [
                'array',
            ],
            'liabilities.*.description' => [
                'required',
                'string',
            ],
            'liabilities.*.category' => [
                'required',
                Rule::enum(LiabilityCategory::class),
            ],
            'liabilities.*.amount' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }
}
