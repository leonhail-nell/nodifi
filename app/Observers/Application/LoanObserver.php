<?php

namespace App\Observers\Application;

use App\Models\Application\Loan;

class LoanObserver
{
    public function updating(Loan $loan): void
    {
        if (! $loan->isDirty(['actual_lender_quote_algorithm_slug', 'selected_lender_quote_algorithm_slug'])) {
            return;
        }

        if (! $loan->application) {
            return;
        }

        $loan->actualLender()->associate(
            ($loan->application->target?->isAssister() ?: false)
                ? $loan->actualLenderQuoteAlgorithm?->lender_id
                : $loan->selectedLenderQuoteAlgorithm?->lender_id
        );
    }
}
