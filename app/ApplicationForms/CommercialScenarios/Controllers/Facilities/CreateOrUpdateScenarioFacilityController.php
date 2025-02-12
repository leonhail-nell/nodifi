<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers\Facilities;

use App\ApplicationForms\CommercialScenarios\Actions\RekeyCommercialScenario;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioFacilityData;
use App\ApplicationForms\CommercialScenarios\Requests\Facilities\CreateOrUpdateScenarioFacilityRequest;
use App\ApplicationForms\Data\Models\UpdateCommercialScenarioFacilityData;
use App\Enums\CommercialLending\FacilityType;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;

class CreateOrUpdateScenarioFacilityController
{
    public function __invoke(
        CreateOrUpdateScenarioFacilityRequest $request,
        RekeyCommercialScenario $rekeyCommercialScenario,
        Application $application,
        CommercialScenario $commercialScenario,
        CommercialScenarioEntity $commercialScenarioEntity,
        ?CommercialScenarioFacility $commercialScenarioFacility = null,
    ) {
        /** @var \App\Models\Application\CommercialScenarioFacility $facility */
        $facility = $commercialScenarioEntity
            ->commercialScenarioFacilities()
            ->updateOrCreate(
                ['id' => $commercialScenarioFacility?->id],
                UpdateCommercialScenarioFacilityData::fromCreateOrUpdateScenarioFacilityRequest($request)->all(),
            )
            ->refresh();

        $facility
            ->commercialScenarioSecurities()
            ->sync($request->collect('securities'));

        // For existing facilities the proposed financials are the same as the existing financials.
        if ($facility->type === FacilityType::Existing) {
            $facility->update([
                'proposed_lender' => $facility->existing_lender,
                'proposed_product' => $facility->existing_product,
                'proposed_amount_financed' => $facility->existing_amount_financed,
                'proposed_term' => $facility->existing_term,
                'proposed_repayment_type' => $facility->existing_repayment_type,
                'proposed_interest_rate' => $facility->existing_interest_rate,
                'proposed_interest_rate_buffer' => $facility->existing_interest_rate_buffer,
                'proposed_has_manual_repayments_calculation' => $facility->existing_has_manual_repayments_calculation,
                'proposed_manual_monthly_repayment' => $facility->existing_manual_monthly_repayment,
                'proposed_manual_annual_repayment' => $facility->existing_manual_annual_repayment,
                'proposed_manual_buffered_monthly_repayment' => $facility->existing_manual_buffered_monthly_repayment,
                'proposed_manual_buffered_annual_repayment' => $facility->existing_manual_buffered_annual_repayment,
            ]);
        }

        $rekeyCommercialScenario($commercialScenario);

        return CommercialScenarioFacilityData::fromFacility($facility->refresh());
    }
}
