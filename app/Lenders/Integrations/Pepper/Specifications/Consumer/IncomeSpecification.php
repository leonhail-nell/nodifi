<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;
use App\Rules\AcceptedEnum;
use Illuminate\Validation\Rule;

class IncomeSpecification extends ValidatorSpecification
{
    public function __construct(
        private Income $income,
    ) {}

    public function rules(): array
    {
        return [
            'Type' => [
                'required',
                new AcceptedEnum(Kinds\Income::class),
            ],
            'Amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'Frequency' => [
                Rule::requiredIf(fn () => $this->income->income_amount),
                'nullable',
                new AcceptedEnum(Frequency::class),
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Type' => $this->income->kind_id,
            'Amount' => $this->income->income_amount,
            'Frequency' => $this->income->income_frequency,
        ];
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message->model($this->income);
    }
}
