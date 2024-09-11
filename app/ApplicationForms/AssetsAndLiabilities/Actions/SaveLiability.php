<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Actions;

use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\ApplicationForms\Data\Models\UpdateLiabilityData;
use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\FinancialObjects\FinancialObjectMapping;
use Illuminate\Support\Collection;

/**
 * Saves a liability without an asset.
 */
class SaveLiability
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Person>|\Illuminate\Support\Collection<array-key, \App\Models\Application\Business>  $parties
     */
    public function __invoke(
        UpdateLiabilityData $liabilityData,
        UpdateExpenseData $expenseData,
        Application $application,
        Collection $parties = new Collection(),
        ?Liability $liability = null,
    ): Liability {
        $liability ??= Liability::create();
        $liability->update($liabilityData->toArray());

        $expense = $liability->expenses->first() ?: $liability->expenses()->create();
        $expense->update([
            'kind_id' => (string) FinancialObjectMapping::from($liability)
                ->to($expense)
                ->validKinds()
                ->first(),
            ...$expenseData->toArray(),
        ]);

        $liability->people()->detach();
        $expense->people()->detach();

        $liability->businesses()->detach();
        $expense->businesses()->detach();

        FinancialObject::from($liability->refresh())
            ->attachApplication($application)
            ->attachParties($parties);

        return $liability->refresh();
    }
}
