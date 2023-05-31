<?php

namespace Database\Seeders\Tenant;

use App\Models\Application\Loan;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;

class SeedActualLenderField extends Seeder
{
    public function run(): void
    {
        Loan::query()
            ->with([
                'application:id,target',
                'actualLenderQuoteAlgorithm:slug,lender_id',
                'selectedLenderQuoteAlgorithm:slug,lender_id',
            ])
            ->where(fn (Builder $query) => $query
                ->whereNotNull('actual_lender_quote_algorithm_slug')
                ->orWhereNotNull('selected_lender_quote_algorithm_slug')
            )
            ->select([
                'id',
                'application_id',
                'actual_lender_quote_algorithm_slug',
                'selected_lender_quote_algorithm_slug',
            ])
            ->lazyById()
            ->each(function (Loan $loan) {
                $loan->actualLender()->associate(
                    ($loan->application->target?->isAssister() ?: false)
                        ? $loan->actualLenderQuoteAlgorithm?->lender_id
                        : $loan->selectedLenderQuoteAlgorithm?->lender_id
                )->save();
            });
    }
}
