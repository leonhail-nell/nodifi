<?php

declare(strict_types=1);

use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\Listeners\AggregateFinancialScorecard;
use App\Calculators\LoanCalculators\Controllers\StoreLoanCalculatorController;
use App\Calculators\StructuredPayments\Listeners\PersistAmortisationSchedule;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\RepaymentType;
use App\Models\Application\Calculator;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;

use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('Calculators', 'LoanCalculators');

beforeEach(function () {
    $this->input = [
        'name' => 'Test Amortisation',
        'lender' => 'alex-bank',
        'type' => ProductType::ChattelMortgageSSA->value,
        'estimatedSettlementDate' => '2024-08-06',
        'purchaseAmountExGst' => '0.00',
        'isGstExempt' => false,
        'purchaseAmount' => '65000.00',
        'cashDeposit' => '0.00',
        'tradeInAmount' => '0.00',
        'payoutAmount' => '0.00',
        'isCarLoan' => true,
        'lctApplies' => false,
        'fuelEfficient' => true,
        'gstFreeAmount' => '0.00',
        'paymentTerms' => 'In Arrears',
        'loanReason' => 'A NEEEEEEW CARRRR!',
        'term' => '60',
        'paymentFrequency' => 'Monthly',
        'wholesaleRate' => '5.00',
        'balloon' => [
            'method' => '$',
            'amount' => '10000.00',
            'percentage' => '0.00',
        ],
        'upfrontFees' => '0.00',
        'financedFees' => '0.00',
        'monthlyFee' => '0.00',
        'brokerage' => [
            'method' => '$',
            'amount' => '2000.00',
            'percentage' => '0.00',
        ],
        'itcApplies' => false,
        'structuredPayments' => [
            [
                'period' => 1,
                'date' => '2024-09-06',
                'paymentAmount' => '2000.00',
                'plusRegularPayment' => false,
            ],
        ],
    ];
});

describe(StoreLoanCalculatorController::class, function () {
    it('authorizes the endpoint', function () {
        postJson(route('api.v2.loan-calculators.store'), [
            'type' => CalculatorType::AmortisationCalculator->value,
            'input' => null,
        ])->assertUnauthorized();
    });

    it('stores loan calculator without application', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.loan-calculators.store'), $this->input)
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($result = $response->json())
                    ->type->toBe(CalculatorType::AmortisationCalculator->value)
                    ->output->not->toBeNull()
                    ->input->not->toBeNull()
                    ->input->lender->slug->toBe('alex-bank')
                    ->and(Calculator::find($result['id'])->application)->toBeNull()
            );

        Event::assertDispatched(
            fn (ApplicationCalculatorWasCreated $event) => $event->calculator->application === null
        );

        Event::assertListening(
            ApplicationCalculatorWasCreated::class,
            AggregateFinancialScorecard::class
        );
    });

    it('stores user in loan calculator', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);
        Passport::actingAs($user = $this->resolveActor('user'));

        postJson(route('api.v2.loan-calculators.store'), $this->input)
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and(Calculator::find($response->json()['id']))
                    ->user_id->toBe($user->id)
            );

        Event::assertDispatched(
            fn (ApplicationCalculatorWasCreated $event) => $event->calculator->application === null
        );

        Event::assertListening(
            ApplicationCalculatorWasCreated::class,
            AggregateFinancialScorecard::class
        );
    });

    it('should not trigger sync tro job', function () {
        Bus::fake();
        Passport::actingAs($user = $this->resolveActor('user'));

        postJson(route('api.v2.loan-calculators.store'), $this->input)
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and(Calculator::find($response->json()['id']))
                    ->user_id->toBe($user->id)
            );

        Bus::assertNotDispatched(SyncTRODataToNodifiCrm::class);
    });

    it('listens to persist amortisation schedule upon creation of amortisation', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);

        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.loan-calculators.store'), $this->input)->assertCreated();

        Event::assertListening(
            ApplicationCalculatorWasCreated::class,
            PersistAmortisationSchedule::class,
        );
    });

    it('stores repayment type for investment commercial property', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.loan-calculators.store'), [
            ...$this->input,
            'type' => ProductType::InvestmentCommercialProperty->value,
            'repaymentType' => RepaymentType::InterestOnly->value,
            'balloon' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => '0.00',
                'percentage' => '0.00',
            ],
            'structuredPayments' => [],
        ])
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->input->repaymentType->toBe(RepaymentType::InterestOnly->value)
            );
    });

    it('validates input request payload', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);

        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.loan-calculators.store', [
            'name' => 'My structured payments',
            'estimatedSettlementDate' => '2024-07-30',
            'purchaseAmount' => 65_000,
            'cashDeposit' => 1_000,
            'tradeInAmount' => 20_000,
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'loanReason' => '',
            'term' => 60,
            'paymentFrequency' => Frequency::monthly()->value,
            'wholesaleRate' => 8.54,
            'balloon' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => '',
                'percentage' => '',
            ],
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type', 'brokerage']);
    });
});
