<?php

namespace App\Observers\Application;

use App\Documents\DataTransferObjects\Loan;
use App\Models\Application as Models;

class LoanObserver
{
    public function updated(Models\Loan $loan): void
    {
        if ($loan->application?->creditProposalDisclosure?->willBeVoid(
            $loan->actualLender ?: new Models\Lender,
            Loan::fromLoan($loan))
        ) {
            $loan->application->creditProposalDisclosure->void();
        }
    }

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
}
