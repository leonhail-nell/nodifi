<?php

declare(strict_types=1);

namespace App\Equifax\BeneficialOwner\Requests;

use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class BeneficialOwnerFormRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'acn' => [
                'required',
                'string',
                'acn',
            ],
        ];
    }
}
