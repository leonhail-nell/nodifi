<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\Nodifi\Enum\Kinds\Part;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeRoleRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'partKind' => [
                'required',
                Rule::in([
                    Part::applicant()->value,
                    Part::nonBorrowingSpouse()->value,
                ]),
            ],
        ];
    }
}
