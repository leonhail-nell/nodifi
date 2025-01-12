<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CopyAddressHistoryRequest extends FormRequest
{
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
