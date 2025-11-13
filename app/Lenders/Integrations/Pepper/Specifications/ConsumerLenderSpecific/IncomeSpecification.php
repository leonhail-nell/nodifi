<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\ConsumerLenderSpecific;

use App\Models\Application\Income;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;

class IncomeSpecification extends ValidatorSpecification
{
    public function __construct(private Income $income) {}

    public function rules(): array
    {
        return [
            'Occupation' => [
                'required',
            ],
            'Industry' => [
                'required',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Occupation' => $this->income->lender_pepper_occupation,
            'Industry' => $this->income->lender_pepper_industry,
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
