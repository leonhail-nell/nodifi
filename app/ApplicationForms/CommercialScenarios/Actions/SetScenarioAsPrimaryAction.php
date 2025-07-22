<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Actions;

use App\Models\Application\CommercialScenario;
use App\Models\Application\Lender;

class SetScenarioAsPrimaryAction
{
    public function __invoke(CommercialScenario $scenario)
    {
        $scenario->application?->commercialScenarios()
            ->where('is_primary', true)
            ->update(['is_primary' => false]);

        $scenario->update(['is_primary' => true]);

        // Update the related loan on the application
        if ($loan = $scenario->application?->loan) {
            $loan->actual_required_loan_amount = $scenario->total_amount_financed->toFloat();

            // Get all unique lender names from the scenario facilities
            $lenderNames = $scenario->commercialScenarioEntities
                ->flatMap->commercialScenarioFacilities
                ->pluck('proposed_lender')
                ->filter()
                ->unique()
                ->values();

            // Update lender information on the loan
            if ($lenderNames->count() === 1) {
                // Try to find a matching lender by name
                $lender = Lender::firstWhere('name', $lenderNames->first());
                $loan->actual_lender_id = $lender ? $lender->id : null;
                $loan->other_lender_name = $lender ? null : $lenderNames->first();
            } else {
                // Multiple or no lenders, use concatenated string
                $loan->actual_lender_id = null;
                $loan->other_lender_name = $lenderNames->implode(', ');
            }

            $loan->save();
        }

        return $scenario;
    }
}
