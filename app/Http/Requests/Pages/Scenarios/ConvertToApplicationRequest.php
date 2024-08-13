<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Scenarios;

use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Rules\AcceptedEnum;
use App\Rules\MobilePhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConvertToApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this
            ->user()
            ->can('update', $this->application);
    }

    public function rules(): array
    {
        return [
            'first_name' => [
                'required',
                'string',
            ],
            'last_name' => [
                'required',
                'string',
            ],
            'mobile' => [
                'required',
                new MobilePhone(),
            ],
            'email' => [
                'required',
                'email',
            ],
            'person_part_kind' => [
                Rule::requiredIf(fn () => ! in_array($this->input('application_type'), [
                    ApplicationType::consumerJoint(),
                    ApplicationType::consumerIndividual(),
                    ApplicationType::consumerIndividualNonBorrowingSpouse(),
                ])),
                Rule::in([
                    Part::director(),
                    Part::beneficialOwner(),
                ]),
            ],
            'application_type' => [
                'required',
                new AcceptedEnum(ApplicationType::class),
            ],
        ];
    }
}
