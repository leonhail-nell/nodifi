<?php

declare(strict_types=1);

namespace Tests\Feature\Enablement\Actions;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Calculators\Enums\CalculatorType;
use App\Enablement\Quotes\Actions\CreateApplicationQuote;
use App\Enablement\Quotes\Exceptions\QuoteException;
use App\Enums\Applications\ProductType as ApplicationsProductType;
use App\Enums\LenderSlug;
use App\Enums\ProductType;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\Quote\TermRequested;
use App\Enums\QuoteSourceType;
use App\Enums\QuoteType;
use App\Enums\YesNo;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\Income;
use App\Models\Application\Lender;
use App\Models\Application\Occupancy;
use App\Models\Application\Purchase;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Carbon\CarbonImmutable;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Lottery;
use Psr\Http\Message\RequestInterface;
use RuntimeException;
use Tests\Concerns\HasQuotes;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
    HasQuotes::class,
)->group('Calculators', 'AmortisationCalculator');

beforeEach(function () {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->beforeApplicationDestroyed(fn () => Lottery::determineResultsNormally());
});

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
        type: QuoteSourceType::LenderComparison
    );

    expect($applicationQuote->loanCalculator)->toBeNull();
    expect($applicationQuote->lenderComparison)->not->toBeNull();
});

it('creates a lender comparison from an empty application', function () {
    Date::setTestNow('30-06-2024');

    $user = $this->resolveActor('user');

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application = Application::factory()
            ->owned($user)
            ->create(),
        type: QuoteSourceType::LenderComparison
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
        ->amount_required->toBe(50_000.0)
        ->balloon_requested->toBe(0.0)
        ->term_requested->toBe((string) TermRequested::TERM_60_MONTHS->value)
        ->asset_type->toBe(AssetType::MotorVehicle->value)
        ->sub_asset_type->toBe(null)
        ->electric_vehicle->toBe(ElectricVehicle::No->value)
        ->vehicle_condition->toBe(Condition::new()->value)
        ->vehicle_year->toBe('2024')
        ->vehicle_purchase_price->toBe(50_000.0)
        ->nvic->toBeNull()
        ->vendor_type->toBe(SaleType::dealer()->value)
        ->deposit->toBe(0.0)
        ->payout_amount->toBe(0.0)
        ->trade_value->toBe(0.0)
        ->asset_broker->toBe(YesNo::No->value)
        ->brokerage_amount->toBe(1_000.0)
        ->brokerage_method->toBe(BrokerageMethod::Dollar->value)
        ->requested_writing_rate->toBe('30.00')
        ->requested_broker_fee->toBe('1000')
        ->customer_discount_rate->toBe('0')
        ->residential_status->toBe(ResidentialSituation::mortgageOwnerOccupied()->value)
        ->term_current_residential->toBe(Date::now()->format('Y-m-d'))
        ->employment_type->toBe(EmploymentJobStatus::selfEmployedCompany()->value)
        ->term_current_employment->toBe(Date::now()->format('Y-m-d'))
        ->credit_history->toBe(CreditStatus::noInfringements()->value)
        ->credit_score_range->toBe('0')
        ->property_owner->toBe(YesNo::No->value)
        ->previous_bankrupt->toBe(YesNo::No->value)
        ->date_of_birth->toEqual(CarbonImmutable::createFromDate(2000, 1, 1))
        ->template->toBe(0);
});

it('fails to create a quote if the application is unowned', function () {
    app(CreateApplicationQuote::class)->__invoke(
        application: Application::factory()->create(),
        type: QuoteSourceType::LenderComparison
    );
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: 'Cannot create quote for application as it is unowned.',
);

it('creates a quote if the application is closed', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    $application = Application::factory()
        ->consumerIndividual()
        ->owned()
        ->create();

    $application->update([
        'status' => ApplicationStatus::closedWon(),
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LoanCalculator
    );

    expect($applicationQuote->lenderComparison)->toBeNull();
    expect($applicationQuote->loanCalculator)->not->toBeNull();
    expect($applicationQuote->loanCalculator)
        ->type->toBe(CalculatorType::AmortisationCalculator);
});

it('creates a loan calculator', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    $application->loan->forceFill([
        'actual_term_payments' => 123,
    ])->save();

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LoanCalculator
    );

    expect($applicationQuote->lenderComparison)->toBeNull();
    expect($applicationQuote->loanCalculator)->not->toBeNull();
    expect($applicationQuote->loanCalculator)
        ->type->toBe(CalculatorType::AmortisationCalculator)
        ->input->term->toBe('123');
});

it('creates a loan calculator that is seperate from the one attached to the loan.', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application = Application::factory()
            ->owned()
            ->consumerIndividual()
            ->has(Calculator::factory()->amortisation())
            ->create(),
        type: QuoteSourceType::LoanCalculator
    );

    expect($applicationQuote->lenderComparison)->toBeNull();
    expect($applicationQuote->loanCalculator)->not->toBeNull();
    expect($applicationQuote->loanCalculator)->type->toBe(CalculatorType::AmortisationCalculator);
    expect($application->calculators)->toHaveCount(2);
});

it('creates a commercial lender comparison', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: Application::factory()
            ->owned()
            ->commercialEntity()
            ->create(),
        type: QuoteSourceType::LenderComparison
    );

    expect($applicationQuote->lenderComparison->loan_product)->toBe(LoanProduct::commercialAsset()->value);
});

it('creates a consumer lender comparison', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: Application::factory()
            ->owned()
            ->consumerIndividual()
            ->create(),
        type: QuoteSourceType::LenderComparison
    );

    expect($applicationQuote->lenderComparison->loan_product)->toBe(LoanProduct::consumerAsset()->value);
});

it('throws when attempting to create a lender comparison for a personal loan application', function () {
    app(CreateApplicationQuote::class)->__invoke(
        application: Application::factory()
            ->owned()
            ->withLoanSelectedLenderPlentiPersonal()
            ->create(),
        type: QuoteSourceType::LenderComparison
    );
})->throws(QuoteException::class);

it('correctly maps a quote setting from a commercial application', function (Application $application) {
    config(['features.quotes.fetch_from_lightning' => false]);

    Date::setTestNow('2024-10-31 00:00:00');

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LenderComparison
    );

    $expectedPayload = getFullAppQuotePayload($application);
    $actualPayload = getQuoteSettingPayload($applicationQuote->lenderComparison);

    // These fields represent new functionality in our quotes form, so we
    // don't want to check them against the old.
    Arr::forget($actualPayload, [
        'payment_terms',
        'brokerage_method',
        'brokerage_amount',
        'trade_in_amount',
        'trade_value',
        'balloon_method',
        'balloon_percentage',
    ]);
    Arr::forget($expectedPayload, [
        'payment_terms',
        'brokerage_method',
        'brokerage_amount',
        'trade_in_amount',
        'trade_value',
        'balloon_method',
        'balloon_percentage',
    ]);

    expect($actualPayload)->toEqual($expectedPayload);
})->with('applications');

it('creates an application quote from multiple securities', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->consumerIndividual()->owned()->create();
    $application->purchases()->delete();

    $application->purchases()->saveMany([
        Purchase::factory()->create([
            'kind_id' => Kinds\Purchase::boatTrailered(),
            'purchase_price' => 100.0,
            'cash_deposit' => 20.0,
            'trade_in_amount' => 30.0,
            'payout_amount' => 40.0,
        ]),
        Purchase::factory()->create([
            'kind_id' => Kinds\Purchase::lightTrailer(),
            'purchase_price' => 100.0,
            'cash_deposit' => 20.0,
            'trade_in_amount' => 30.0,
            'payout_amount' => 40.0,
        ]),
    ]);

    // Run the observers to recalculate everything because that's where
    // the calculations are.
    $application->purchases->first()->save();

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LenderComparison
    );

    expect($applicationQuote->lenderComparison)
        ->amount_required->toBe(180.0)
        ->vehicle_purchase_price->toBe(200.0)
        ->deposit->toBe(40.0)
        ->trade_in_amount->toBeNull()
        ->trade_value->toBe(60.0)
        ->payout_amount->toBe(80.0);
});

it('sets the product type from the application when creating a loan calculator', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->has(Calculator::factory()->amortisation())
        ->create();

    $application->loan->update([
        'product_type' => ApplicationsProductType::PersonalLoan,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LoanCalculator
    );

    expect($applicationQuote->loanCalculator->input->type)
        ->toBe(ApplicationsProductType::PersonalLoan);
});

it('sets a default product type when the application product type is business funding when creating a loan calculator', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    $application = Application::factory()
        ->owned()
        ->commercialEntity()
        ->has(Calculator::factory()->amortisation())
        ->create();

    $application->loan->update([
        'product_type' => ApplicationsProductType::BusinessFunding,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LoanCalculator
    );

    expect($applicationQuote->loanCalculator->input->type)
        ->toBe(ApplicationsProductType::ChattelMortgageSSA);
});

it('sets a default product type when the application product type is not set when creating a loan calculator', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->has(Calculator::factory()->amortisation())
        ->create();

    $application->loan->update([
        'product_type' => null,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LoanCalculator
    );

    expect($applicationQuote->loanCalculator->input->type)
        ->toBe(ApplicationsProductType::ConsumerLoan);
});

it('maps different loan terms and payment frequencies to lender comparison terms', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()
        ->consumerIndividual()
        ->owned()
        ->create();

    $application->loan->update([
        'actual_term_months' => 12,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LenderComparison
    );

    expect($applicationQuote->lenderComparison)->term_requested->toBe((string) TermRequested::TERM_12_MONTHS->value);
});

it('will default loan term if unable to map to valid term', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()
        ->consumerIndividual()
        ->owned()
        ->create();

    $application->loan->update([
        'actual_term_months' => 71,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LenderComparison
    );

    expect($applicationQuote->lenderComparison)->term_requested->toBe((string) TermRequested::TERM_60_MONTHS->value);
});

it('maps the lender when creating a loan calculator quote', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()
        ->consumerIndividual()
        ->owned()
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper->value)->id,
    ]);

    $applicationQuote = app(CreateApplicationQuote::class)->__invoke(
        application: $application,
        type: QuoteSourceType::LoanCalculator
    );

    expect($applicationQuote->loanCalculator->input->lender->name)->toBe('Pepper');
});

dataset('applications', [
    'Commercial Business' => function () {
        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

        $application->loan->update([
            'sale_type' => SaleType::privateSale()->value,
            'requested_balloon' => 1000,
            'actual_balloon' => 1000,
            'requested_required_loan_amount' => 73100,
            'requested_writing_rate' => 18,
            'actual_required_loan_amount' => 73100,
            'actual_term_months' => 48,
            'requested_broker_fee' => 1200,
            'actual_broker_fee' => 1200,
        ]);

        $application->primaryBusiness()->update([
            'date_registered_gst' => '2018-10-31 00:00:00',
        ]);
        $application->purchases->first()->update([
            'payout_amount' => 100.0,
            'retail_value' => 83_000.0,
            'trade_low' => 78_000.0,
            'trade_value' => 81_000.0,
        ]);

        return $application;
    },
    'Consumer Individual' => function () {
        $application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => test()->resolveActor('user'),
        ]);

        $application->loan->update([
            'sale_type' => SaleType::saleBuyback()->value,
            'requested_payment_terms' => PaymentTerm::inAdvance()->value,
            'actual_payment_terms' => PaymentTerm::inAdvance()->value,
            'personal_loan_reason' => null,
            'requested_balloon' => 1000,
            'actual_balloon' => 1000,
            'requested_required_loan_amount' => 73100,
            'requested_writing_rate' => null,
            'actual_writing_rate' => null,
            'actual_required_loan_amount' => 73100,
            'actual_term_months' => 48,
            'requested_broker_fee' => 1200,
            'actual_broker_fee' => 1200,
        ]);

        $income = Income::factory()->currentPaygEmployment()->create([
            'start_date' => '2024-01-01',
            'self_employed_date_registered_abn' => null,
            'self_employed_date_registered_gst' => null,
            'income_verification_method' => null,
            'estimated_gap_before_in_weeks' => null,
        ]);
        $previousIncome = Income::factory()->previousPaygEmployment()->create([
            'start_date' => '2023-01-01',
            'end_date' => '2023-06-01',
            'self_employed_date_registered_abn' => null,
            'self_employed_date_registered_gst' => null,
            'estimated_gap_before_in_weeks' => null,
        ]);
        $application->primaryApplicant()->incomes()->save($income);
        $application->primaryApplicant()->incomes()->save($previousIncome);

        $occupany = Occupancy::factory()->current()->create([
            'start_date' => '2024-01-01',
            'estimated_term_in_months' => 0,
        ]);
        $previousOccupancy = Occupancy::factory()->previous()->create([
            'start_date' => '2023-01-01',
            'end_date' => '2023-06-01',
            'estimated_term_in_months' => 0,
        ]);
        $application->primaryApplicant()->occupancies()->save($occupany);
        $application->primaryApplicant()->occupancies()->save($previousOccupancy);

        $application->purchases()->save(Purchase::factory()->boatTrailered()->create());

        return $application;
    },
    'Commercial Individual' => function () {
        $application = Application::factory()->commercialSoleTrader()->create([
            'owner_user_id' => test()->resolveActor('user'),
        ]);

        $application->loan->update([
            'sale_type' => SaleType::saleBuyback()->value,
            'requested_payment_terms' => PaymentTerm::inAdvance()->value,
            'actual_payment_terms' => PaymentTerm::inAdvance()->value,
            'personal_loan_reason' => null,
            'requested_balloon' => 1000,
            'actual_balloon' => 1000,
            'requested_required_loan_amount' => 73100,
            'requested_writing_rate' => null,
            'actual_writing_rate' => null,
            'actual_required_loan_amount' => 73100,
            'requested_term_months' => 48,
            'requested_broker_fee' => 1200,
            'actual_broker_fee' => 1200,
        ]);

        $income = Income::factory()->currentPaygEmployment()->create([
            'start_date' => '2024-01-01',
            'self_employed_date_registered_abn' => '2024-02-02',
            'self_employed_date_registered_gst' => '2024-02-04',
            'income_verification_method' => IncomeVerificationMethod::selfDeclaration()->value,
            'estimated_gap_before_in_weeks' => null,
        ]);
        $previousIncome = Income::factory()->previousPaygEmployment()->create([
            'start_date' => '2023-01-01',
            'end_date' => '2023-06-01',
            'self_employed_date_registered_abn' => null,
            'self_employed_date_registered_gst' => null,
            'estimated_gap_before_in_weeks' => null,
        ]);
        $application->primaryApplicant()->incomes()->save($income);
        $application->primaryApplicant()->incomes()->save($previousIncome);

        $occupany = Occupancy::factory()->current()->create([
            'start_date' => '2024-01-01',
            'estimated_term_in_months' => 0,
        ]);
        $previousOccupancy = Occupancy::factory()->previous()->create([
            'start_date' => '2023-01-01',
            'end_date' => '2023-06-01',
            'estimated_term_in_months' => 0,
        ]);
        $application->primaryApplicant()->occupancies()->save($occupany);
        $application->primaryApplicant()->occupancies()->save($previousOccupancy);

        $application->purchases()->save(Purchase::factory()->boatTrailered()->create());

        return $application;
    },
]);

function getFullAppQuotePayload(Application $application): array
{
    $payload = [];
    test()->mockGuzzle(
        responses: [
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], test()->fixture('lightning-response-run-quote-consumer-individual', false)),
        ],
        middleware: [
            Middleware::tap(before: function (RequestInterface $request) use (&$payload) {
                if ($request->getUri()->getPath() === '/v1/quotes/run') {
                    parse_str((string) $request->getBody(), $payload);
                }
            }),
        ]
    );
    app(QuoteController::class)->runFullApp($application, ['lenders' => []]);
    ksort($payload);

    return $payload;
}

function getQuoteSettingPayload(QuoteSetting $quoteSetting): array
{
    $payload = [];
    test()->mockGuzzle(
        responses: [
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], test()->fixture('lightning-response-run-quote-consumer-individual', false)),
        ],
        middleware: [
            Middleware::tap(before: function (RequestInterface $request) use (&$payload) {
                if ($request->getUri()->getPath() === '/v1/quotes/run') {
                    parse_str((string) $request->getBody(), $payload);
                }
            }),
        ]
    );
    app(QuoteController::class)->runQuoteSetting($quoteSetting, ['lenders' => []]);
    ksort($payload);

    return $payload;
}
