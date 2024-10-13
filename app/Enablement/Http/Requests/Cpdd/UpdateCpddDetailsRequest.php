<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests\Cpdd;

use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCpddDetailsRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'recommendationReason' => [
                'nullable',
                'string',
            ],
        ];
    }
}
