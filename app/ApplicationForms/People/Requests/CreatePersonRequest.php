<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePersonRequest extends FormRequest
{
    public function rules()
    {
        return [
            ...Ruleset::person('personalDetails.'),
            'partKind' => [
                'required',
                Rule::in([
                    Part::applicant()->value,
                    Part::nonBorrowingSpouse()->value,
                ]),
            ],
            'selectExisting' => [
                'boolean',
            ],
            'existingContact' => [
                'required_if:selectExisting,true',
                Rule::when($this->selectExisting, [
                    Rule::exists(Person::class, 'id'),
                ]),
            ],
        ];
    }
}
