<?php

declare(strict_types=1);

use App\Enums\Applications\ProductType;
use App\Enums\YesNo;
use App\Features\CommercialInvestmentProduct;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Lixi\Actions\AssociateCommercialLendingApplication;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicants;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Laravel\Pennant\Feature;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, InvokesActions::class)->group('Lixi', 'Lixi-Action');

it('does not modify the loan when application type is not commercial lending', function () {
    $application = Application::factory()->withPrimaryIndividualApplicant()->create();

    $traveler = new LixiTraveler();
    $traveler->setApplication($application->refresh());

    $originalKindId = $application->loan->kind_id;
    $originalLoanType = $application->loan->loan_type;

    $this->invokeAction(AssociateCommercialLendingApplication::class, $traveler, [
        'loans' => ['application_type' => 'Consumer - Individual'],
    ]);

    expect($application->loan->refresh())
        ->kind_id->toBe($originalKindId)
        ->loan_type->toBe($originalLoanType);
});

it('sets loan to company kind for commercial lending when feature flag is inactive', function () {
    $application = Application::factory()->withPrimaryIndividualApplicant()->create();

    $traveler = new LixiTraveler();
    $traveler->setApplication($application->refresh());

    $this->invokeAction(AssociateCommercialLendingApplication::class, $traveler, [
        'loans' => ['application_type' => 'Commercial - Lending'],
    ]);

    expect($application->loan->refresh())
        ->kind_id->toBe(Kinds\Loan::company()->value)
        ->loan_type->toEqual(LoanType::unknown())
        ->finance_for_business_purposes->toBe(YesNo::Yes->value);
});

it('sets loan to individual kind with investment product when feature flag is active and applicant is not a sole trader', function () {
    Feature::define(CommercialInvestmentProduct::class, true);

    $application = Application::factory()->withPrimaryIndividualApplicant()->create();

    $traveler = new LixiTraveler();
    $traveler->setApplication($application->refresh());

    $this->invokeAction(AssociateCommercialLendingApplication::class, $traveler, [
        'loans' => ['application_type' => 'Commercial - Lending'],
    ]);

    expect($application->loan->refresh())
        ->kind_id->toBe(Kinds\Loan::individual()->value)
        ->loan_type->toEqual(LoanType::assetFinance())
        ->finance_for_business_purposes->toBe(YesNo::Yes->value)
        ->product_type->toBe(ProductType::InvestmentCommercialProperty);
});

it('sets loan to company kind for commercial lending when feature flag is active but applicant is a sole trader', function () {
    Feature::define(CommercialInvestmentProduct::class, true);

    $application = Application::factory()->withPrimaryIndividualApplicant()->create();

    /** @var \App\Models\Application\Person $primaryApplicant */
    $primaryApplicant = $application->primaryApplicant();
    $primaryApplicant->update(['is_sole_trader' => true]);

    $traveler = new LixiTraveler();
    $traveler->setApplication($application->refresh());

    $this->invokeAction(AssociateCommercialLendingApplication::class, $traveler, [
        'loans' => ['application_type' => 'Commercial - Lending'],
    ]);

    expect($application->loan->refresh())
        ->kind_id->toBe(Kinds\Loan::company()->value)
        ->loan_type->toEqual(LoanType::unknown())
        ->finance_for_business_purposes->toBe(YesNo::Yes->value);
});

it('deviates a commercial lending package with an individual (non-sole-trader) applicant to the commercial investment product', function () {
    Feature::define(CommercialInvestmentProduct::class, true);

    $application = Application::factory()->has(Loan::factory())->create();

    $traveler = LixiTraveler::make()
        ->setApplication($application->refresh())
        ->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/individual-commercial-lending')));

    $this->invokeAction(AssociatePersonApplicants::class, $traveler);

    expect($application->refresh()->primaryApplicant())
        ->not->toBeNull()
        ->is_sole_trader->toBeFalse()
        ->first_name->toBe('Some')
        ->last_name->toBe('Guy')
        ->email->toBe('person@local.lmg');

    $this->invokeAction(AssociateCommercialLendingApplication::class, $traveler, [
        'loans' => ['application_type' => 'Commercial - Lending'],
    ]);

    expect($application->loan->refresh())
        ->kind_id->toBe(Kinds\Loan::individual()->value)
        ->loan_type->toEqual(LoanType::assetFinance())
        ->finance_for_business_purposes->toBe(YesNo::Yes->value)
        ->product_type->toBe(ProductType::InvestmentCommercialProperty);
});
