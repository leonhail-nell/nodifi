<?php

declare(strict_types=1);

use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CommercialScenarioSecurity;
use App\View\Components\CreditPapers\Data\ProposedFacilities\DetailedFacilityBreakdown;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(DetailedFacilityBreakdown::class, function () {
    it('will default an existing to be paid out product type to `Payout`', function () {
        $facility = CommercialScenarioFacility::factory()
            ->for(CommercialScenarioEntity::factory()
                ->for($scenario = CommercialScenario::factory()->for(Application::factory()))
                ->for(Business::factory())
            )
            ->hasAttached(CommercialScenarioSecurity::factory()->for($scenario))
            ->create([
                'type' => FacilityType::ExistingToBePaidOut,
                'proposed_amount_financed' => 1_000_000,
                'proposed_term' => 60,
                'proposed_repayment_type' => RepaymentType::PrincipalAndInterest,
                'proposed_interest_rate' => 5.0,
                'proposed_interest_rate_buffer' => 1.5,
            ]);

        expect(DetailedFacilityBreakdown::fromFacility($facility))
            ->proposedProductType->toBe('Payout');
    });

    it('will blank out fields if they are default values', function () {
        $facility = CommercialScenarioFacility::factory()
            ->for(CommercialScenarioEntity::factory()
                ->for($scenario = CommercialScenario::factory()->for(Application::factory()))
                ->for(Business::factory())
            )
            ->hasAttached(CommercialScenarioSecurity::factory()->for($scenario))
            ->create([
                'type' => FacilityType::New,
                'existing_loan_amount' => 0.0,
                'existing_loan_repayment' => 0.0,
                'proposed_loan_amount' => 0.0,
                'proposed_loan_repayment' => 0.0,
                'existing_lender' => '',
                'existing_product' => Product::Other,
                'existing_amount_financed' => 0.0,
                'existing_term' => 0,
                'existing_repayment_type' => RepaymentType::PrincipalAndInterest,
                'existing_interest_rate' => 0.0,
                'existing_interest_rate_buffer' => 0.0,
                'existing_has_manual_repayments_calculation' => true,
                'existing_manual_monthly_repayment' => 0.0,
                'existing_manual_buffered_monthly_repayment' => 0.0,
                'existing_loan_reference' => '',
                'proposed_lender' => '',
                'proposed_product' => Product::Other,
                'proposed_amount_financed' => 0.0,
                'proposed_term' => 0,
                'proposed_repayment_type' => RepaymentType::PrincipalAndInterest,
                'proposed_interest_rate' => 0.0,
                'proposed_interest_rate_buffer' => 0.0,
                'proposed_has_manual_repayments_calculation' => true,
                'proposed_manual_monthly_repayment' => 0.0,
                'proposed_manual_buffered_monthly_repayment' => 0.0,
            ]);

        expect(DetailedFacilityBreakdown::fromFacility($facility))
            ->existingLender->toBe('-')
            ->existingProductType->toBe('-')
            ->existingTerm->toBe('-')
            ->existingRepaymentType->toBe('-')
            ->existingLoanReference->toBe('-')
            ->existingInterestRate->toBe('-')
            ->existingBuffer->toBe('-')
            ->existingAmountFinanced->toBe('-')
            ->existingMonthlyRepayment->toBe('-')
            ->existingRepaymentBuffer->toBe('-')
            ->proposedLender->toBe('-')
            ->proposedTerm->toBe('-')
            // Is not blanked in this case because the type is 'New'
            ->proposedRepaymentType->toBe('Principal And Interest')
            ->proposedInterestRate->toBe('-')
            ->proposedBuffer->toBe('-')
            ->proposedAmountFinanced->toBe('-')
            ->proposedRepaymentBuffer->toBe('-');
    });
});
