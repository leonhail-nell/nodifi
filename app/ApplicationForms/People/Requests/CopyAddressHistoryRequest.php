<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\Models\Application\Person;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CopyAddressHistoryRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'personId' => [
                'required',
                Rule::exists(Person::class, 'id'),
            ],
        ];
    }
}
