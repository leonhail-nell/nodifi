<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Actions;

use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\FinancialObjects\FinancialObjectMapping;

class EnsureExpensesHaveLiabilities
{
    public function __invoke(Application $application): Application
    {
        $application->load(['expenses.liabilities']);

        $application
            ->expenses
            ->filter->requiresLiability()
            ->filter->doesntHaveLiability()
            ->each(fn ($expense) => FinancialObject::empty()->addLiability(
                liability: Liability::forceCreate(['kind_id' => (string) FinancialObjectMapping::from($expense)
                    ->to(Liability::make())
                    ->validKinds()
                    ->first(),
                ]),
                attachedExpense: $expense,
            ));

        return $application;
    }
}
