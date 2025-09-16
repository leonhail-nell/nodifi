<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;
use App\Rules\AcceptedEnum;

class LiabilitySpecification extends ValidatorSpecification
{
    public function __construct(
        private Liability $liability,
    ) {}

    public function rules(): array
    {
        return [
            'Type' => [
                'required',
                new AcceptedEnum(Kinds\Liability::class),
            ],
            'Financial Institution' => [
                'required',
                'string',
                'max:255',
                'regex:/^[^|]*$/',
            ],
            'Amount Financed' => [
                'nullable',
                'numeric',
                'min:0',
                'max:10000000',
            ],
            'Amount Owing' => [
                'nullable',
                'numeric',
                'min:0',
                'max:10000000',
            ],
            'Payment Amount' => [
                'nullable',
                'numeric',
                'min:0',
                'max:10000000',
            ],
            'Payment Frequency' => [
                'nullable',
                'required_with:Payment Amount',
                new AcceptedEnum(Frequency::class),
            ],
            'Owner' => [
                'min:1',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Type' => $this->liability->kind_id,
            'Financial Institution' => $this->liability->financial_institution,
            'Amount Financed' => $this->liability->amount_borrowed,
            'Amount Owing' => $this->liability->amount_owing,
            'Payment Amount' => $this->liability->expenses->first()?->payment_amount,
            'Payment Frequency' => $this->liability->expenses->first()?->payment_frequency,
            'Owner' => $this->liability->people->count(),
        ];
    }

    public function messages(): array
    {
        return [
            'Financial Institution' => [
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
        return $message->model($this->liability);
    }
}
