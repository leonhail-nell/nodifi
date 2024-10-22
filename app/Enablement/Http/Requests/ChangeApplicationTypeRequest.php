<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\LoanType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'loanType' => [
                'required',
                new AcceptedEnum(LoanType::class),
            ],
            'isForBusinessUse' => [
                'required_if:type,'.ApplicantType::person()->value,
                'nullable',
                'boolean',
            ],
            'primaryPerson' => [
                'nullable',
                Rule::exists(Person::class, 'id'),
            ],
            'secondaryPerson' => [
                'nullable',
                Rule::exists(Person::class, 'id'),
            ],
            'secondaryPersonRole' => [
                Rule::excludeIf(fn () => is_null($this->input('secondaryPerson'))),
                Rule::in([
                    Part::applicant()->value,
                    Part::nonBorrowingSpouse()->value,
                ]),
            ],
        ];
    }
}
