<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;

class LivingExpensesSpecification extends ValidatorSpecification
{
    public function __construct(private Application $application) {}

    public function rules(): array
    {
        return [
            'Values.*' => [
                'nullable',
                'numeric',
                'min:0',
                'max:10000000',
            ],
        ];
    }

    public function data(): array
    {
        $livingExpense = $this
            ->application
            ->expenses
            ->first(fn ($expense) => $expense->isLivingExpenses());

        return [
            'Values' => $livingExpense
                ?->livingExpenses
                ->map->monthly_amount
                ->map->toFloat()
                ->all() ?: [],
        ];
    }

    public function messages(): array
    {
        return [
            'Values.*' => [
                'numeric' => 'Living expense must be a number.',
                'max' => 'Each living expense must be between $0 and $10,000,000.',
                'min' => 'Each living expense must be between $0 and $10,000,000.',
            ],
        ];
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message->model($this
            ->application
            ->expenses
            ->first(fn ($expense) => $expense->isLivingExpenses()));
    }
}
