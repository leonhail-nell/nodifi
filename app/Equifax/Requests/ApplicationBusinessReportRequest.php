<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Equifax\Enums\Product;
use App\Models\Application\Business;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ApplicationBusinessReportRequest extends FormRequest
{
    public function rules()
    {
        return [
            'businessId' => [
                'required',
                'string',
                Rule::exists(Business::class, 'id')->where('application_id', $this->route('application')?->id), // @phpstan-ignore-line
            ],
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

    public function business(): Business
    {
        return Business::findOrFail($this->string('businessId')->toString());
    }
}
