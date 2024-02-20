<?php

declare(strict_types=1);

namespace App\Calculators\StatementOfPosition\Requests;

use App\Calculators\StatementOfPosition\Data\AssetCategory;
use App\Calculators\StatementOfPosition\Data\LiabilityCategory;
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
            'nameOfApplicant' => [
                'required',
                'string',
            ],
            'description' => [
                'required',
                'string',
            ],
            'assets' => [
                'required',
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
                'required',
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
