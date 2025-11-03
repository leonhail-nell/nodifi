<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetType;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;
use App\Rules\AcceptedEnum;
use Illuminate\Support\Facades\Date;

class PurchaseSpecification extends ValidatorSpecification
{
    public function __construct(
        private Purchase $purchase,
    ) {}

    public function rules(): array
    {
        /** @var \App\Lenders\Integrations\Pepper\Enum\Consumer\AssetType|null $type */
        $type = AssetType::fromNodifi($this->purchase->kind_id);

        return [
            'Type' => [
                'required',
                new AcceptedEnum(Kinds\Purchase::class),
            ],
            'Condition' => [
                'required',
                new AcceptedEnum(Condition::class),
            ],
            'NVIC' => [
                'nullable',
                'string',
                'max:50',
            ],
            'HIN' => [
                $type?->hasHin() ? 'required' : 'nullable',
                'string',
                'between:12,14',
            ],
            'Compliance Date' => [
                'nullable',
                'date',
            ],
            'Odometer' => [
                'nullable',
                'integer',
                'min:0',
                'max:1000000',
            ],
            'Engine Number' => [
                'nullable',
                'string',
                'max:40',
            ],
            'VIN' => [
                'nullable',
                'string',
                'max:17',
            ],
            'Registration Number' => [
                'nullable',
                'string',
                'max:20',
            ],
            'Variant' => [
                'nullable',
                'string',
                'regex:/^[^|]*$/',
            ],
            'Year of Manufacture' => [
                'required',
                'integer',
                'min:0',
                'max:3000',
            ],
            'Serial Number' => [
                'nullable',
                'string',
                'max:25',
            ],
            'Hours' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'New Purchase Age' => [
                'accepted',
            ],
            'Condition if Private Sale' => [
                'accepted',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Type' => $this->purchase->kind_id,
            'Condition' => $this->purchase->condition,
            'NVIC' => $this->purchase->nvic,
            'HIN' => $this->purchase->hin,
            'Compliance Date' => $this->purchase->compliance_date,
            'Odometer' => $this->purchase->odometer,
            'Engine Number' => $this->purchase->engine_number,
            'VIN' => $this->purchase->vin,
            'Registration Number' => $this->purchase->registration_number,
            'Variant' => $this->purchase->variant,
            'Year of Manufacture' => $this->purchase->year_of_manufacture,
            'Serial Number' => $this->purchase->serial_number,
            'Hours' => $this->purchase->hours,
            'New Purchase Age' => ! (Date::now()->year - $this->purchase->year_of_manufacture > 3
                && Condition::tryFrom($this->purchase->condition)?->isNew()),
            'Condition if Private Sale' => $this->purchase->application?->loan?->sale_type !== SaleType::privateSale()->value
                || $this->purchase->condition === Condition::used()->value,
        ];
    }

    public function attributes(): array
    {
        return [
            'NVIC' => 'NVIC',
            'HIN' => 'HIN',
            'VIN' => 'VIN',
        ];
    }

    public function messages(): array
    {
        return [
            'New Purchase Age' => [
                'accepted' => 'Model year can not be more then 3 years old for a new asset purchase.',
            ],
            'Variant' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Condition if Private Sale' => [
                'accepted' => 'The purchase condition must be "Used" if the sale type is "Private Sale".',
            ],
        ];
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message->model($this->purchase);
    }
}
