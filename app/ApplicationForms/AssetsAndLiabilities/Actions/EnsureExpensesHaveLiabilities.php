<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Actions;

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\FinancialObjects\FinancialObjectMapping;
use Illuminate\Support\Facades\Log;

class EnsureExpensesHaveLiabilities
{
    public function __invoke(Application $application): Application
    {
        $application->load(['expenses.liabilities']);

        $application
            ->expenses
            ->filter->requiresLiability()
            ->filter->doesntHaveLiability()
            ->each($this->createLiabilityForExpense(...));

        return $application;
    }

    private function createLiabilityForExpense(
        Expense $expense,
    ): FinancialObject {
        $kindId = FinancialObjectMapping::from($expense)
            ->to(Liability::make())
            ->validKinds()
            ->first();

        if (is_null($kindId)) {
            Log::info("No kind found for expense `{$expense->id}` on application `{$expense->application?->id}`.");

            return FinancialObject::empty();
        }

        return FinancialObject::empty()->addLiability(
            liability: Liability::forceCreate([
                'kind_id' => (string) $kindId,
            ]),
            attachedExpense: $expense,
        );
    }
}
