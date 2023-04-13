<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Concerns;

use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use Illuminate\Http\Request;

trait HasServiceabilityInput
{
    protected function serviceabilityInput(array $overrides = []): ServiceabilityInput
    {
        return ServiceabilityInput::fromRequest(new Request(array_merge([
            'new_commitment_monthly_payment' => 2000,
            'accommodation_expense' => 4000,
            'credit_card_limit' => 10000,
            'owner_occupied_mortgage_balance' => 600000,
            'other_liability_expenses' => 0,
            'general_living_declared' => 2000,
            'applicants' => 1,
            'relationship_status' => 'Single',
            'dependant_count' => 0,
            'residential_status' => 'Mortgage - Owner Occupied',
            'net_monthly_total_income_primary_applicant' => 10000,
            'net_monthly_total_income_secondary_applicant' => null,
            'net_monthly_total_income_non_borrowing_spouse' => null,
            'state' => 'SA',
        ], $overrides)));
    }

    protected function singleApplicantInput(int $dependants = 0, array $overrides = []): ServiceabilityInput
    {
        return $this->serviceabilityInput(array_merge([
            'dependant_count' => $dependants,
        ], $overrides));
    }

    protected function jointApplicantInput(int $dependants = 0, array $overrides = []): ServiceabilityInput
    {
        return $this->serviceabilityInput(array_merge([
            'applicants' => 2,
            'relationship_status' => 'Partnered',
            'dependant_count' => $dependants,
        ], $overrides));
    }

    protected function nonBorrowingSpouseInput(int $dependants = 0, array $overrides = []): ServiceabilityInput
    {
        return $this->serviceabilityInput(array_merge([
            'applicants' => 1,
            'relationship_status' => 'Partnered',
            'dependant_count' => $dependants,
        ], $overrides));
    }
}
