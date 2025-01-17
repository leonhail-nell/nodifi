<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeApplicationTypeRequest extends FormRequest
{
    public function rules()
    {
        return [
            'type' => [
                'required',
                Rule::enum(ApplicationFormType::class),
            ],
            'loanType' => [
                'required',
                Rule::in([
                    LoanType::assetFinance()->value,
                    LoanType::unsecured()->value,
                ]),
            ],
            'isForBusinessUse' => [
                'required_if:type,'.ApplicationFormType::Individual->value,
                'nullable',
                'boolean',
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
                Rule::in([
                    Kinds\Part::applicant()->value,
                    Kinds\Part::nonBorrowingSpouse()->value,
                ]),
            ],
        ];
    }
}
