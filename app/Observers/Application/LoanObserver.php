<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Documents\Actions\VoidDocument;
use App\Models\Application as Models;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Log;

class LoanObserver
{
    public function __construct(
        private readonly VoidDocument $voidDocument,
    ) {}

    public function created(Models\Loan $loan): void
    {
        Log::info('Loan created', [
            'application_id' => $loan->application?->id,
            'loan_id' => $loan->id,
            'created_at' => $loan->created_at,
        ]);
    }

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
        Log::info('Loan saved', [
            'application_id' => $loan->application?->id,
            'loan_id' => $loan->id,
            'created_at' => $loan->created_at,
        ]);

        if ($loan->isDirty() && $loan->application?->shouldUpdateNodifiCrm()) {
            Log::info('Dispatching sync jobs', [
                'application_id' => $loan->application->id,
                'loan_id' => $loan->id,
            ]);

            SyncApplicationToNodifiCrm::dispatch($loan->application)->afterCommit();
            SyncTRODataToNodifiCrm::dispatch($loan->application)->afterCommit();
        }
    }
}
