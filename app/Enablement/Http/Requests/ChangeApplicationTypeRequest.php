<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeApplicationTypeRequest extends FormRequest
{
    public function rules()
    {
        $isCoPilot = $this->application->isCoPilot();

        return [
            'type' => [
                'required',
                Rule::enum(ApplicationFormType::class),
                Rule::when($isCoPilot, [
                    Rule::in([
                        ApplicationFormType::Individual->value,
                        ApplicationFormType::Business->value,
                    ]),
                ]),
            ],
            'isForBusinessUse' => [
                'required_if:type,'.ApplicationFormType::Individual->value,
                'nullable',
                'boolean',
                Rule::when($isCoPilot, [
                    'accepted',
                ]),
            ],
            'primaryPerson' => [
                'nullable',
                'present_with:secondaryPerson',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application?->id),
            ],
            'secondaryPerson' => [
                'nullable',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application?->id),
            ],
            'secondaryPersonRole' => [
                'nullable',
                'required_with:secondaryPerson',
                Rule::when(
                    $this->boolean('isForBusinessUse'),
                    rules: [
                        Rule::in([
                            Kinds\Part::applicant()->value,
                        ]),
                    ],
                    defaultRules: [
                        Rule::in([
                            Kinds\Part::applicant()->value,
                            Kinds\Part::nonBorrowingSpouse()->value,
                        ]),
                    ],
                ),
            ],
        ];
    }
}
