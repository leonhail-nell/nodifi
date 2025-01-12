<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\Nodifi\Enum\Kinds\Part;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeRoleRequest extends FormRequest
{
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
