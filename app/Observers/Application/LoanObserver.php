<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application as Models;

class LoanObserver
{
    public function updating(Models\Loan $loan): void
    {
        if (! $loan->isDirty(['actual_lender_quote_algorithm_slug', 'selected_lender_quote_algorithm_slug'])) {
            return;
        }

        $loan->actualLender()->associate(
            ($loan->application?->target?->isAssister() ?: false)
                ? $loan->actualLenderQuoteAlgorithm?->lender_id
                : $loan->selectedLenderQuoteAlgorithm?->lender_id
        );
    }

    public function updated(Models\Loan $loan): void
    {
        if ($loan->isDirty()) {

            $loan->actual_naf = $loan->total_naf;
            $loan->actual_total_amount_financed = $loan->total_naf;
        }
    }
}
