<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application as Models;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;

class LoanObserver
{
    public function saving(Models\Loan $loan): void
    {
        $loan->actual_total_amount_financed = $loan->total_naf;
    }

    public function updating(Models\Loan $loan): void
    {
        if ($loan->isDirty(['actual_lender_quote_algorithm_slug', 'selected_lender_quote_algorithm_slug'])) {
            $loan->actualLender()->associate(
                $loan->actualLenderQuoteAlgorithm?->lender_id ?: $loan->selectedLenderQuoteAlgorithm?->lender_id
            );
        }
    }

    public function saved(Models\Loan $loan): void
    {
        if ($loan->isDirty() && $loan->application?->shouldUpdateNodifiCrm()) {
            SyncApplicationToNodifiCrm::dispatch($loan->application);
            SyncTRODataToNodifiCrm::dispatch($loan->application);
        }
    }
}
