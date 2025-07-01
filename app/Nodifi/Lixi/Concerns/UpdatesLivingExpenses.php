<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Concerns;

use App\ApplicationForms\Expenses\Actions\UpdateLivingExpenses;
use App\ApplicationForms\Expenses\Data\LivingExpense;
use App\Enums\LivingExpenseType;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;

trait UpdatesLivingExpenses
{
    private function updateLivingExpenses(Expense $expense, Collection $livingExpenseData): void
    {
        $livingExpenses = $livingExpenseData
            ->except(['kind_id', 'payment_amount', 'payment_frequency'])
            ->reject(fn (string $_, string $key) => blank($key))
            ->map(fn (string $amount, string $livingExpenseType) => LivingExpense::make(
                frequency: Frequency::monthly(),
                // Living expenses can be apportioned and may already exist, so we need to add any existing living expense amounts.
                amount: $expense
                    ->livingExpenseByType(LivingExpenseType::from($livingExpenseType))
                    ->monthly_amount
                    ->add(Money::make($amount)),
                type: LivingExpenseType::from($livingExpenseType)
            ))
            ->values();

        app(UpdateLivingExpenses::class)->__invoke(
            $expense,
            ...$livingExpenses
        );

        $expense->save();
    }
}
