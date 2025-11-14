<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Models\Application\Expense;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;

class ExpenseSpecification extends ValidatorSpecification
{
    public function __construct(private Expense $expense) {}

    public function rules(): array
    {
        return [
            'Frequency' => [
                'required',
            ],
            'Amount' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Amount' => $this->expense->payment_amount ?: 0,
            'Frequency' => $this->expense->payment_frequency,
        ];
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message->model($this->expense);
    }
}
