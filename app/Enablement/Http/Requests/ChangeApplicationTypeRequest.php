<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Nodifi\Enum\ApplicantType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class ChangeApplicationTypeRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'type' => [
                'required',
                new AcceptedEnum(ApplicantType::class),
            ],
            'isForBusinessUse' => [
                'required_if:type,'.ApplicantType::person()->value,
                'nullable',
                'boolean',
            ],
        ];
    }
}
