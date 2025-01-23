<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Documents\Actions\VoidDocument;
use App\Models\Application as Models;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;

class LoanObserver
{
    public function __construct(
        private readonly VoidDocument $voidDocument,
    ) {}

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

    public function updated(Models\Loan $loan): void
    {
        if ($loan->application) {
            $this->voidDocument->__invoke($loan->application);
        }
    }

    public function saved(Models\Loan $loan): void
    {
        if ($loan->isDirty() && $loan->application?->shouldUpdateNodifiCrm()) {
            SyncApplicationToNodifiCrm::dispatch($loan->application)->afterCommit();
            SyncTRODataToNodifiCrm::dispatch($loan->application)->afterCommit();
        }
    }
}
