<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Enablement\Quotes\Actions\CreateApplicationQuote;
use App\Enablement\Quotes\Enums\ApplicationQuoteType;
use App\Enums\ProductType;
use App\Enums\Purchases\VendorType;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\QuoteType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Calculators', 'AmortisationCalculator');

it('creates a lender comparison', function () {
    Date::setTestNow('30-06-2024');

    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'locked_discount' => 2.2,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application = Application::factory()
            ->owned($user)
            ->consumerIndividual()
            ->create(),
        type: ApplicationQuoteType::LenderComparison
    );

    expect($applicationQuote->loanCalculator)->toBeNull();
    expect($applicationQuote->lenderComparison)->not->toBeNull();
    expect($applicationQuote->lenderComparison)
        ->user_id->toBe((int) $application->owner_user_id)
        ->quote_type->toBe(QuoteType::Application)
        ->name->toBe('Lender Comparison')
        ->description->toBe('')
        ->product_type->toBe(ProductType::Secured)
        ->loan_product->toBe((string) LoanProduct::consumerAsset())
        ->amount_required->toBe(65296.0)
        ->balloon_requested->toBe(0.0)
        ->term_requested->toBe('36')
        ->asset_type->toBe(AssetType::MotorVehicle->value)
        ->sub_asset_type->toBe(null)
        ->electric_vehicle->toBe(ElectricVehicle::FullElectric->value)
        ->vehicle_condition->toBe((string) Condition::used())
        ->vehicle_year->toBe('2019')
        ->vehicle_purchase_price->toBe(88296.0)
        ->nvic->toBe('06E719')
        ->vendor_type->toBe(VendorType::Dealer->value)
        ->deposit->toBe(10000.0)
        ->payout_amount->toBe(2000.0)
        ->trade_value->toBe(15000.0)
        ->asset_broker->toBe(YesNo::No->value)
        ->brokerage_amount->toBeNull()
        ->brokerage_method->toBeNull()
        ->requested_writing_rate->toBeNull()
        ->requested_broker_fee->toBe('0')
        ->customer_discount_rate->toBe('2.2')
        ->residential_status->toBe((string) ResidentialSituation::mortgageOwnerOccupied())
        ->term_current_residential->toBeNull()
        ->employment_type->toBe((string) EmploymentJobStatus::fullTime())
        ->term_current_employment->toBeNull()
        ->credit_history->toBe((string) CreditStatus::noInfringements())
        ->credit_score_range->toBe('999')
        ->property_owner->toBe(YesNo::No->value)
        ->previous_bankrupt->toBe(YesNo::No->value)
        ->date_of_birth->format('Y-m-d')->toBe('1990-05-05')
        ->template->toBe(0);
});

it('creates a lender comparison from an empty application', function () {
    Date::setTestNow('30-06-2024');

    $user = $this->resolveActor('user');

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application = Application::factory()
            ->owned($user)
            ->create(),
        type: ApplicationQuoteType::LenderComparison
    );

    expect($applicationQuote->loanCalculator)->toBeNull();
    expect($applicationQuote->lenderComparison)->not->toBeNull();
    expect($applicationQuote->lenderComparison)
        ->user_id->toBe((int) $application->owner_user_id)
        ->quote_type->toBe(QuoteType::Application)
        ->name->toBe('Lender Comparison')
        ->description->toBe('')
        ->product_type->toBe(ProductType::Unsecured)
        ->loan_product->toBe((string) LoanProduct::commercialAsset())
        ->amount_required->toBe(0.0)
        ->balloon_requested->toBe(0.0)
        ->term_requested->toBe('48')
        ->asset_type->toBe(AssetType::OtherEquipment->value)
        ->sub_asset_type->toBe(AssetTypeOtherEquipment::OtherNotListed->value)
        ->electric_vehicle->toBe(ElectricVehicle::No->value)
        ->vehicle_condition->toBe(Condition::new()->value)
        ->vehicle_year->toBe('2024')
        ->vehicle_purchase_price->toBeNull()
        ->nvic->toBeNull()
        ->vendor_type->toBe(SaleType::dealer()->value)
        ->deposit->toBeNull()
        ->payout_amount->toBe(0.0)
        ->trade_value->toBe(0.0)
        ->asset_broker->toBe(YesNo::No->value)
        ->brokerage_amount->toBe(0.0)
        ->brokerage_method->toBe(BrokerageMethod::Dollar->value)
        ->requested_writing_rate->toBe('0')
        ->requested_broker_fee->toBe('0')
        ->customer_discount_rate->toBeNull()
        ->residential_status->toBe(ResidentialSituation::renterAgent()->value)
        ->term_current_residential->toBeNull()
        ->employment_type->toBe(EmploymentJobStatus::selfEmployedCompany()->value)
        ->term_current_employment->toBeNull()
        ->credit_history->toBe(CreditStatus::noInfringements()->value)
        ->credit_score_range->toBeNull()
        ->property_owner->toBe(YesNo::No->value)
        ->previous_bankrupt->toBe(YesNo::No->value)
        ->date_of_birth->toBeNull()
        ->template->toBe(0);
});

it('fails to create a quote if the application is unowned', function () {
    app(CreateApplicationQuote::class)->__invoke(
        application: Application::factory()->create(),
        type: ApplicationQuoteType::LenderComparison
    );
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: 'Cannot create quote for application as it is unowned.',
);

it('fails to create a quote if the application is closed', function () {
    $application = Application::factory()
        ->owned()
        ->create();

    $application->update([
        'status' => ApplicationStatus::closedWon(),
    ]);

    app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: ApplicationQuoteType::LenderComparison
    );
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: 'Cannot create quote for application as it is closed.',
);

it('creates a loan calculator', function () {
    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: Application::factory()
            ->owned()
            ->consumerIndividual()
            ->create(),
        type: ApplicationQuoteType::LoanCalculator
    );

    expect($applicationQuote->lenderComparison)->toBeNull();
    expect($applicationQuote->loanCalculator)->not->toBeNull();
    expect($applicationQuote->loanCalculator)
        ->type->toBe(CalculatorType::AmortisationCalculator);
});

it('creates a loan calculator that is seperate from the one attached to the loan.', function () {
    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application = Application::factory()
            ->owned()
            ->consumerIndividual()
            ->has(Calculator::factory()->amortisation())
            ->create(),
        type: ApplicationQuoteType::LoanCalculator
    );

    expect($applicationQuote->lenderComparison)->toBeNull();
    expect($applicationQuote->loanCalculator)->not->toBeNull();
    expect($applicationQuote->loanCalculator)->type->toBe(CalculatorType::AmortisationCalculator);
    expect($application->calculators)->toHaveCount(2);
});

it('creates a commercial lender comparison', function () {
    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application = Application::factory()
            ->owned()
            ->commercialEntity()
            ->create(),
        type: ApplicationQuoteType::LenderComparison
    );

    expect($applicationQuote->lenderComparison->loan_product)->toBe(LoanProduct::commercialAsset()->value);
});

it('creates a consumer lender comparison', function () {
    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application = Application::factory()
            ->owned()
            ->consumerIndividual()
            ->create(),
        type: ApplicationQuoteType::LenderComparison
    );

    expect($applicationQuote->lenderComparison->loan_product)->toBe(LoanProduct::consumerAsset()->value);
});
