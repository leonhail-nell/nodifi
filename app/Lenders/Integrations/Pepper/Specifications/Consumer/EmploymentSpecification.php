<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Models\Application\Employment;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use Illuminate\Validation\Rule;

class EmploymentSpecification extends ValidatorSpecification
{
    public function __construct(
        private Employment $employment,
    ) {}

    public function rules(): array
    {
        return [
            'Situation' => [
                'required',
                new AcceptedEnum(IncomeSituation::class),
            ],
            'Start Date' => [
                'required',
                'date',
            ],
            'End Date' => [
                'required_if:Situation,Previous',
                'nullable',
                'date',
            ],
            'Time in Months' => [
                'required',
                'integer',
                'min:0',
                'max:1200',
            ],
            'Employment Status' => [
                'required',
                new AcceptedEnum(EmploymentJobStatus::class),
            ],
            'Employer Name' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[^|]*$/',
            ],
            'Contact Name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'Street Number' => [
                Rule::requiredIf($this->employment->isCurrent()),
                'nullable',
                'string',
                'regex:/^[^|]*$/',
                'max:30',
            ],
            'Street Name' => [
                Rule::requiredIf($this->employment->isCurrent()),
                'nullable',
                'string',
                'regex:/^[^|]*$/',
                'max:30',
            ],
            'Street Type' => [
                Rule::requiredIf($this->employment->isCurrent()),
                'nullable',
                'string',
                'regex:/^[^|]*$/',
                'max:30',
            ],
            'State' => [
                Rule::requiredIf($this->employment->isCurrent()),
                'nullable',
                'string',
                new AcceptedEnum(State::class),
            ],
            'Postcode' => [
                Rule::requiredIf($this->employment->isCurrent()),
                'string',
                'regex:/^[^|]*$/',
                'max:10',
            ],
            'ABN' => [
                Rule::requiredIf($this->employment->isSelfEmployed()),
                'nullable',
                'string',
                'regex:/^[^|]*$/',
            ],
            'Landline' => [
                'nullable',
                new AustralianPhone(),
                'starts_with:02,03,07,08,1300,1800',
            ],
            'Mobile' => [
                'nullable',
                'string',
                'regex:/^[^|]*$/',
                'starts_with:04',
                'max:10',
            ],
            'Landline or Mobile' => [
                'accepted',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Situation' => $this->employment->income_situation,
            'Start Date' => $this->employment->start_date,
            'End Date' => $this->employment->end_date,
            'Time in Months' => $this->employment->duration->months,
            'Employment Status' => $this->employment->employment_job_status,
            'Employer Name' => $this->employment->entityName(),
            'Contact Name' => $this->employment->employment_contact_person,
            'Street Number' => $this->employment->address?->street_number,
            'Street Name' => $this->employment->address?->street_name,
            'Street Type' => $this->employment->address?->street_type,
            'State' => $this->employment->address?->state,
            'Postcode' => $this->employment->address?->postcode,
            'ABN' => $this->employment->abn,
            'Landline' => $this->employment->employment_contact_phone,
            'Mobile' => $this->employment->contact_person_direct_mobile,
            'Landline or Mobile' => (! $this->employment->income_kind?->isPAYGEmployment()) || ($this->employment->isPrevious()) || (
                filled($this->employment->employment_contact_phone)
                || filled($this->employment->contact_person_direct_mobile)
            ),
        ];
    }

    public function attributes(): array
    {
        return [
            'ABN' => 'ABN',
        ];
    }

    public function messages(): array
    {
        return [
            'Employer Name' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Street Number' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Street Name' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Street Type' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Postcode' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'ABN' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Mobile' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Landline or Mobile' => [
                'accepted' => 'A landline or mobile number must be supplier for a current PAYG employment.',
            ],
        ];
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message->model($this->employment);
    }
}
