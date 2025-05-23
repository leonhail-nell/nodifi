<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Equifax\Enums\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ApplicationBusinessReportRequest extends FormRequest
{
    public function rules()
    {
        return [
            'product' => [
                'required',
                Rule::in([
                    Product::CompanyBeneficialOwnership->value,
                    Product::CompanyFileCurrent->value,
                ]),
            ],
            'organisationName' => [
                'required',
                'string',
                'max:255',
            ],
            'acn' => [
                'required',
                'string',
                'acn',
            ],
            'abn' => [
                'sometimes',
                'string',
            ],
        ];
    }
}
