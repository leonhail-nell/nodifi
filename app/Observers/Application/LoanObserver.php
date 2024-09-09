<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application as Models;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;

class LoanObserver
{
    public function updating(Models\Loan $loan): void
    {
        if ($loan->isDirty()) {
            $loan->actual_total_amount_financed = $loan->total_naf;
        }

        if ($loan->isDirty(['actual_lender_quote_algorithm_slug', 'selected_lender_quote_algorithm_slug'])) {
            $loan->actualLender()->associate(
                ($loan->application?->target?->isAssister() ?: false)
                    ? $loan->actualLenderQuoteAlgorithm?->lender_id
                    : $loan->selectedLenderQuoteAlgorithm?->lender_id
            );
        }
    }

    public function updated(Models\Loan $loan): void
    {
        if ($loan->application?->group?->usesNodifiCrm() && $loan->isDirty()) {
            SyncApplicationToNodifiCrm::dispatch($loan->application);
            SyncTRODataToNodifiCrm::dispatch($loan->application);
        }
    }
}
