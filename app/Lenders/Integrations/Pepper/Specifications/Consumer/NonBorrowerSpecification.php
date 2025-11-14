<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Models\Application\Person;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;

class NonBorrowerSpecification extends ValidatorSpecification
{
    public function __construct(
        private Person $person,
    ) {}

    public function rules(): array
    {
        return [
            'First Name' => [
                'required',
                'string',
                'max:40',
                'regex:/^[^|]*$/',
            ],
            'Middle Name' => [
                'nullable',
                'string',
                'max:80',
                'regex:/^[^|]*$/',
            ],
            'Last Name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[^|]*$/',
            ],
            'Mobile' => [
                'required',
                'string',
                'regex:/^[^|]*$/',
                'starts_with:04',
                'max:10',
            ],
            'Email' => [
                'required',
                'string',
                'regex:/^[^|]*$/',
                'max:255',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'First Name' => $this->person->first_name,
            'Middle Name' => $this->person->middle_name,
            'Last Name' => $this->person->last_name,
            'Mobile' => $this->person->mobile_phone,
            'Email' => $this->person->email,
        ];
    }

    public function messages(): array
    {
        return [
            'First Name' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Middle Name' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Last Name' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
        ];
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message->model($this->person);
    }
}
