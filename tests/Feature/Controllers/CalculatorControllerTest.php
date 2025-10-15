<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\AggregationMethod;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Enums\DataSource;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\Events\FinancialScorecardWasAggregated;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Calculators\Listeners\AggregateFinancialScorecard;
use App\Calculators\StatementsOfPosition\Data\ApplicantType;
use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Listeners\PersistAmortisationSchedule;
use App\Calculators\WALE\Data\Input as WaleInput;
use App\Enums\Kind;
use App\Models\Application as Models;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\deleteJson;
use function Pest\Laravel\getJson;
use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

beforeEach(function () {
    Date::setTestNow('2024-04-10');
});

describe('List application calculators', function () {
    it('lists calculators for an application', function () {
        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->has(
            Models\Calculator::factory()->times(3)
        )->for($user, 'owner')->create();

        getJson(route('api.v2.applications.forms.calculators.index', $application))
            ->assertOk()
            ->assertJsonCount(3)
            ->tap(function (TestResponse $response) {
                expect($response)->toHavePaginatedDataCollection(CalculatorData::class);
            });
    });

    it('authorises listing calculators for an application', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Models\Application::factory()->has(
            Models\Calculator::factory()->times(3)
        )->create();

        getJson(
            route('api.v2.applications.forms.calculators.index', $application),
        )->assertForbidden();
    });
});

describe('Display application calculators', function () {
    it('authorises viewing a calculator', function () {
        Passport::actingAs($this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory())
            ->create();

        getJson(route('api.v2.applications.forms.calculators.show', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]))->assertForbidden();
    });

    it('retrieves a calculator', function () {
        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->hasAttached(Models\Business::factory([
                'business_legal_name' => 'Pooppad',
            ]))
            ->hasAttached(Models\Person::factory([
                'first_name' => 'Mike',
                'middle_name' => null,
                'last_name' => 'Dyrynda',
            ]))
            ->create();

        getJson(route('api.v2.applications.forms.calculators.show', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]))
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->isForConsolidatedGroup->toBeFalse()
                    ->aggregateChildren->toBeEmpty()
                    ->parties->{0}->name->toBe('Pooppad')
                    ->parties->{1}->name->toBe('Mike Dyrynda')
            );
    });
});

describe('Create application calculators', function () {
    it('authorises creating a calculator for an application', function () {
        $application = Models\Application::factory()->owned()->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'input' => null,
        ])->assertUnauthorized();
    });

    it('authorises persisting a calculator for an application', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Models\Application::factory()->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'input' => null,
        ])->assertForbidden();
    });

    it('creates a calculator for an application', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'input' => null,
            'dataSource' => DataSource::All->value,
        ])
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->type->toBe(CalculatorType::BusinessActivityStatement->value)
                    ->input->toBeNull()
                    ->dataSource->toBe(DataSource::All->value)
                    ->isForConsolidatedGroup->toBeTrue()
                    ->aggregateChildren->toBeEmpty()
            );

        Event::assertDispatched(
            fn (ApplicationCalculatorWasCreated $event) => $event->calculator->application->is($application)
        );

        Event::assertListening(
            ApplicationCalculatorWasCreated::class,
            AggregateFinancialScorecard::class
        );
    });

    it('creates a calculator for a consolidated group with aggregate children', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::FinancialScorecard->value,
            'input' => null,
            'parties' => [],
            'aggregateChildren' => [
                ($calculator = Models\Calculator::factory()->financialScorecard()->for($application)->create([
                    'input' => null,
                ]))->id,
            ],
        ])
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->input->not->toBeNull()
                    ->isForConsolidatedGroup->toBeTrue()
                    ->aggregateChildren->toMatchArray([
                        $calculator->id,
                    ])
            );

        Event::assertDispatched(
            fn (FinancialScorecardWasAggregated $event) => $event->calculator->application->is($application)
        );
    });

    it('creates a calculator for a consolidated group with aggregate children only if the business is related', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'input' => null,
            'aggregateChildren' => [
                Models\Calculator::factory()->create()->id,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('aggregateChildren.0');

        Event::assertNotDispatched(FinancialScorecardWasAggregated::class);
    });

    it('creates a calculator for a consolidated group only aggregating four most recent periods', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::FinancialScorecard->value,
            'input' => null,
            'parties' => [],
            'aggregateChildren' => [
                ($calculator = Models\Calculator::factory()->financialScorecard()->for($application)->create())->id,
                Models\Calculator::factory()->financialScorecard()->for($application)->create()->id,
            ],
        ])
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->isForConsolidatedGroup->toBeTrue()
                    ->aggregateChildren->toHaveCount(2)
                    ->input->not->toBeNull()
                    ->input->periods->toHaveCount(4)
                    ->input->periods->{0}->year->toBe('2024')
                    ->and($calculator->input->periods->toCollection()->pluck('year'))
                    ->toHaveCount(5)
                    ->first()->toBe('2024')
            );

        Event::assertDispatched(
            fn (FinancialScorecardWasAggregated $event) => $event->calculator->application->is($application)
        );
    });

    it('creates a calculator for a consolidated group and annualises the data if required for aggregation', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::FinancialScorecard->value,
            'input' => null,
            'parties' => [],
            'aggregateChildren' => [
                ($calculator = Models\Calculator::factory()->financialScorecard()->for($application)->create([
                    'input' => Scorecard::from([
                        'businessName' => "Mike's Crayon Emporium",
                        'businessId' => 'some business id',
                        'numberOfPeriods' => '1',
                        'periodType' => PeriodType::Financial->value,
                        'description' => 'somme calculator description',
                        'toYear' => '2024',
                        'periods' => [
                            [
                                'year' => '2024',
                                'dataType' => DataType::Interim->value,
                                'numberOfMonths' => '2',
                                'operatingRevenue' => '100000',
                                'costOfGoodsSold' => '100000',
                                'netProfitBeforeTax' => '100000',
                                'taxPaid' => '100000',
                                'interestPaid' => '100000',
                                'depreciationAmount' => '100000',
                                'incomeExpenseAdjustment' => [
                                    [
                                        'description' => 'Some adjustment',
                                        'amount' => '100000',
                                    ],
                                ],
                                'ownersSalaryAdjustments' => '100000',
                                'dividends' => '100000',
                            ],
                        ],
                    ]),
                ]))->id,
                Models\Calculator::factory()->financialScorecard()->for($application)->create()->id,
            ],
        ])
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->isForConsolidatedGroup->toBeTrue()
                    ->aggregateChildren->toHaveCount(2)
                    ->input->not->toBeNull()
                    ->input->periods->toHaveCount(4)
                    ->input->periods->{3}->year->toBe('2021')
                    ->input->periods->{3}->operatingRevenue->value->toBe('5000000.00')
            );

        Event::assertDispatched(
            fn (FinancialScorecardWasAggregated $event) => $event->calculator->application->is($application)
        );
    });

    it('creates a calculator for an application with person if present', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();
        $person = $application->people()->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::FinancialScorecard->value,
            'parties' => [
                [
                    'kind' => [
                        'id' => Kind::Person->value,
                        'name' => Kind::Person->name,
                    ],
                    'id' => $person->id,
                ],
            ],
        ])
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->type->toBe(CalculatorType::FinancialScorecard->value)
                    ->isForConsolidatedGroup->toBeFalse()
                    ->parties->{0}->id->toBe($person->id)
                    ->parties->{0}->name->toBe('Person')
            );

        Event::assertNotDispatched(FinancialScorecardWasAggregated::class);
    });

    it('creates a calculator for an application with person only if associated with application', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();
        $person = Models\Person::create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::FinancialScorecard->value,
            'parties' => [
                [
                    'kind' => [
                        'id' => Kind::Person->value,
                        'name' => Kind::Person->name,
                    ],
                    'id' => $person->id,
                ],
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('parties.0.id');

        Event::assertNotDispatched(FinancialScorecardWasAggregated::class);
    });

    it('creates a calculator for an application with business if present', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();
        $business = $application->businesses()->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::FinancialScorecard->value,
            'parties' => [
                [
                    'kind' => [
                        'id' => Kind::Business->value,
                        'name' => Kind::Business->name,
                    ],
                    'id' => $business->id,
                ],
            ],
        ])
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->type->toBe(CalculatorType::FinancialScorecard->value)
                    ->isForConsolidatedGroup->toBeFalse()
                    ->parties->{0}->id->toBe($business->id)
                    ->parties->{0}->name->toBe('Business '.$business->id)
            );

        Event::assertNotDispatched(FinancialScorecardWasAggregated::class);
    });

    it('creates a calculator for an application with business only if associated with application', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();
        $business = Models\Business::create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::FinancialScorecard->value,
            'parties' => [
                [
                    'kind' => [
                        'id' => Kind::Business->value,
                        'name' => Kind::Business->name,
                    ],
                    'id' => $business->id,
                ],
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('parties.0.id');

        Event::assertNotDispatched(FinancialScorecardWasAggregated::class);
    });

    /**
     * @param  class-string<\App\Calculators\Data\CalculatorInput>  $inputType
     */
    it('creates a calculator for an application with input if present', function (
        array $input,
        CalculatorType $type,
        string $inputType,
        string $method = 'from',
    ) {
        Queue::fake([
            CreateFoldersForApplication::class,
            SyncTRODataToNodifiCrm::class,
        ]);

        test()->travelTo('2024-04-10 15:10:00');

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => $type->value,
            'input' => $input,
        ])
            ->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->type->toBe($type->value)
                    ->dataSource->toBeNull()
                    ->input->toMatchArray(call_user_func([$inputType, $method], $input)->toArray())
                    ->isForConsolidatedGroup->toBeTrue()
                    ->aggregateChildren->toBeEmpty()
            );
    })->with([
        'Financial Scorecard' => [
            [
                'businessName' => "Mike's Crayon Emporium",
                'businessId' => 'some business id',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'description' => 'somme calculator description',
                'toYear' => '2024',
                'periods' => [
                    [
                        'year' => '2024',
                        'dataType' => DataType::Interim->value,
                        'numberOfMonths' => '1',
                        'operatingRevenue' => '0',
                        'costOfGoodsSold' => '0',
                        'netProfitBeforeTax' => '0',
                        'taxPaid' => '0',
                        'interestPaid' => '0',
                        'depreciationAmount' => '0',
                        'ownersSalaryAdjustments' => '0',
                        'dividends' => '0',
                    ],
                ],
            ],
            CalculatorType::FinancialScorecard,
            Scorecard::class,
        ],
        'BAS Calculator' => [
            [
                'fiscalQuarters' => [
                    [
                        'endDate' => '2023-06-30',
                        'totalSalesExGst' => '0',
                        'gstOnSales' => '0',
                        'totalPurchasesExGst' => '0',
                        'gstOnPurchases' => '0',
                        'adjustments' => '0',
                        'salariesAndWages' => '0',
                    ],
                ],
            ],
            CalculatorType::BusinessActivityStatement,
            BasCalculatorInput::class,
        ],
        'Statement of Position' => [
            [
                'applicants' => [
                    [
                        'name' => 'Michael Dyrynda',
                        'applicantType' => ApplicantType::People->value,
                        'identifier' => 903110920857751552,
                    ],
                ],
                'description' => 'Lets see how we are going!',
                'cash' => [
                    [
                        'asset' => [
                            'description' => 'Savings',
                            'amount' => 1_000,
                        ],
                        'liability' => [],
                    ],
                    [
                        'asset' => [
                            'description' => 'Savings',
                            'amount' => 42_000,
                        ],
                        'liability' => [],
                    ],
                ],
                'property' => [
                    [
                        'asset' => [
                            'description' => '123 Fake Street Adelaide SA 5000',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'category' => 'Mortgages',
                            'amount' => 400_000,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => '132 Fake Street Adelaide SA 5000',
                            'amount' => 1_200_000,
                        ],
                        'liability' => [],
                    ],
                ],
                'investment' => [
                    [
                        'asset' => [
                            'description' => 'Crypto',
                            'amount' => 20_000,
                        ],
                        'liability' => [
                            'category' => 'Investment',
                            'amount' => 15_000,
                        ],
                    ],
                ],
                'vehicle' => [
                    [
                        'asset' => [
                            'description' => 'CAr',
                            'amount' => 25_000,
                        ],
                        'liability' => [
                            'category' => 'Loan',
                            'amount' => 10_000,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => 'Boat',
                            'amount' => 50_000,
                        ],
                        'liability' => [],
                    ],
                ],
                'business' => [
                    [
                        'asset' => [
                            'description' => 'Cool Startup',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'category' => 'Investment',
                            'amount' => 400_000,
                        ],
                    ],
                ],
                'other' => [
                    [
                        'asset' => [],
                        'liability' => [
                            'category' => 'Hospital Bills',
                            'amount' => 10_000,
                        ],
                    ],
                ],
            ],
            CalculatorType::StatementOfPosition,
            Input::class,
        ],
        'Weighted Average Lease Expiry' => [
            [
                'name' => 'Wale Calculator',
                'description' => 'My wale calculator persistence',
                'leases' => [
                    [
                        'address' => '123 Fake Street',
                        'lettableArea' => '100',
                        'annualRent' => '1000',
                        'remainingTerm' => '1',
                    ],
                    [
                        'address' => '45 Fake Street',
                        'lettableArea' => '100',
                        'annualRent' => '1000',
                        'remainingTerm' => '1',
                    ],
                ],
            ],
            CalculatorType::WeightedAverageLeaseExpiry,
            WaleInput::class,
        ],
        'Amortisation Calculator' => [
            [
                'name' => 'Test Amortisation',
                'type' => 'chattel-mortgage-ssa',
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
                        'period' => '1',
                        'date' => '2024-09-06',
                        'paymentAmount' => '2000.00',
                        'plusRegularPayment' => false,
                    ],
                ],
            ],
            CalculatorType::AmortisationCalculator,
            AmortisationFormData::class,
            'fromArray',
        ],
    ]);

    it('listens for an amortisation calculator creation', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->owned($user)->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::AmortisationCalculator,
            'input' => [
                'name' => 'Test Amortisation',
                'type' => 'chattel-mortgage-ssa',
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
                        'period' => '1',
                        'date' => '2024-09-06',
                        'paymentAmount' => '2000.00',
                        'plusRegularPayment' => false,
                    ],
                ],
            ],
        ])->assertCreated();

        Event::assertListening(
            ApplicationCalculatorWasCreated::class,
            PersistAmortisationSchedule::class,
        );
    });

    it('persists an amortisation calculator schedule on creation', function () {
        Queue::fake([
            CreateFoldersForApplication::class,
            SyncTRODataToNodifiCrm::class,
        ]);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->owned($user)->create();

        postJson(route('api.v2.applications.forms.calculators.store', $application), [
            'type' => CalculatorType::AmortisationCalculator,
            'input' => [
                'name' => 'Test Amortisation',
                'type' => 'chattel-mortgage-ssa',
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
                        'period' => '1',
                        'date' => '2024-09-06',
                        'paymentAmount' => '2000.00',
                        'plusRegularPayment' => false,
                    ],
                ],
            ],
        ])
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                $schedule = Models\AmortisationSchedule::where('calculator_id', $response->json('id'))->get();

                expect($schedule)->toHaveCount(60);

                expect($schedule->first())
                    ->payment_date->toDateString()->toBe('2024-09-06')
                    ->period->toBe(1)
                    ->principal->toBe(1667.86)
                    ->interest->toBe(332.14)
                    ->remaining_principal->toBe(63_332.14)
                    ->running_balance->toBe(74_924.78)
                    ->amount->toBe(2_000.0)
                    ->additional_payment_amount->toBe(2_000.0)
                    ->additional_payment_includes_regular->toBeFalse();
            });
    });
});

describe('Update application calculators', function () {
    it('associates the person if specified when updating', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        $person = $calculator->application->people()->create([
            'first_name' => 'Test',
            'last_name' => 'User',
        ]);

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'parties' => [
                [
                    'kind' => [
                        'id' => Kind::Person->value,
                        'name' => Kind::Person->name,
                    ],
                    'id' => $person->id,
                ],
            ],
        ])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->type->toBe(CalculatorType::FinancialScorecard->value)
                    ->dataSource->toBeNull()
                    ->isForConsolidatedGroup->toBeFalse()
                    ->input->toMatchArray($calculator->input->toArray())
                    ->parties->{0}->id->toBe($person->id)
                    ->parties->{0}->name->toBe('Test User')
            );

        Event::assertNotDispatched(FinancialScorecardWasAggregated::class);
    });

    it('can only associate person related to the calculator application when updating', function () {
        Event::fake(ApplicationCalculatorWasUpdated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        $person = Models\Person::create();

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'parties' => [
                [
                    'kind' => [
                        'id' => Kind::Person->value,
                        'name' => Kind::Person->name,
                    ],
                    'id' => $person->id,
                ],
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('parties.0.id');

        Event::assertNotDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('associates the business if specified when updating', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        $business = $calculator->application->businesses()->create([
            'registered_business_name' => 'Testing Emporium',
        ]);

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'parties' => [
                [
                    'kind' => [
                        'id' => Kind::Business->value,
                        'name' => Kind::Business->name,
                    ],
                    'id' => $business->id,
                ],
            ],
        ])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->type->toBe(CalculatorType::FinancialScorecard->value)
                    ->input->toMatchArray($calculator->input->toArray())
                    ->dataSource->toBeNull()
                    ->isForConsolidatedGroup->toBeFalse()
                    ->people->toBeEmpty()
                    ->parties->{0}->id->toBe($business->id)
                    ->parties->{0}->name->toBe('Testing Emporium')
            );

        Event::assertNotDispatched(FinancialScorecardWasAggregated::class);
    });

    it('can only associate business related to the calculator application when updating', function () {
        Event::fake(ApplicationCalculatorWasUpdated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        $business = Models\Business::create();

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'parties' => [
                [
                    'kind' => [
                        'id' => Kind::Business->value,
                        'name' => Kind::Business->name,
                    ],
                    'id' => $business->id,
                ],
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('parties.0.id');

        Event::assertNotDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('authorises updating an existing application calculator when updating', function () {
        Event::fake(ApplicationCalculatorWasUpdated::class);

        Passport::actingAs($this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory())
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'input' => [
                'some' => 'existing',
                'data' => 'updated',
            ],
        ])->assertForbidden();

        Event::assertNotDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('detaches people and businesses if an empty input is provided when updating', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->hasAttached(Models\Business::factory())
            ->hasAttached(Models\Person::factory())
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        expect($calculator)->isForApplication()->toBeFalse();

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'parties' => [],
        ])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->isForConsolidatedGroup->toBeTrue()
                    ->parties->toBeEmpty()
            );

        Event::assertNotDispatched(FinancialScorecardWasAggregated::class);
    });

    it('replaces aggregate children when updating', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->financialScorecard()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create();

        expect($calculator)->isForApplication()->toBeTrue();

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'aggregateChildren' => [
                ($otherCalculator = Models\Calculator::factory()->financialScorecard()->for($calculator->application)->create())->id,
            ],
        ])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->isForConsolidatedGroup->toBeTrue()
                    ->aggregateChildren->toMatchArray([
                        $otherCalculator->id,
                    ])
            );

        Event::assertListening(
            ApplicationCalculatorWasUpdated::class,
            AggregateFinancialScorecard::class,
        );

        Event::assertDispatched(FinancialScorecardWasAggregated::class);
    });

    it('replaces aggregate children when updating only if associated with application', function () {
        Event::fake(ApplicationCalculatorWasUpdated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        expect($calculator)->isForApplication()->toBeTrue();

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => CalculatorType::BusinessActivityStatement->value,
            'aggregateChildren' => [
                Models\Business::factory()->create()->id,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('aggregateChildren.0');

        Event::assertNotDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('disallows updating a financial scorecard if it is an aggregate root', function () {
        Event::fake(ApplicationCalculatorWasUpdated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create([
                'type' => CalculatorType::FinancialScorecard,
                'aggregate_children' => [
                    Models\Calculator::factory()->financialScorecard()->for(Models\Application::factory()->owned($user))->create()->id,
                ],
            ]);

        expect($calculator)->isForApplication()->toBeTrue();

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'input' => [
                'some' => 'data',
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('calculator');

        Event::assertNotDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('allows updating a financial scorecard if it is manually consolidated root', function () {
        Event::fake(ApplicationCalculatorWasUpdated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'parties' => [
                [
                    'id' => null,
                    'kind' => [
                        'id' => null,
                        'name' => null,
                    ],
                    'name' => 'Consolidated Group',
                ],
            ],
            'input' => [
                'businessName' => "Ben's Crayon Emporium",
                'businessId' => 'some business id',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'description' => 'some calculator description',
                'toYear' => '2024',
                'periods' => [
                    [
                        'year' => '2024',
                        'dataType' => DataType::Interim->value,
                        'numberOfMonths' => '1',
                        'operatingRevenue' => '0',
                        'costOfGoodsSold' => '0',
                        'netProfitBeforeTax' => '0',
                        'taxPaid' => '0',
                        'interestPaid' => '0',
                        'depreciationAmount' => '0',
                        'ownersSalaryAdjustments' => '0',
                        'dividends' => '0',
                    ],
                ],
            ],
            'dataSource' => DataSource::Manual->value,
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->aggregationMethod->toBe(AggregationMethod::Manual->value)
                ->type->toBe(CalculatorType::FinancialScorecard->value)
                ->dataSource->toBe(DataSource::Manual->value)
                ->isForConsolidatedGroup->toBeTrue()
                ->aggregateChildren->toBeEmpty()
                ->input->numberOfPeriods->toBe('1')
                ->input->toYear->toBe('2024')
                ->input->periods->toHaveCount(1)
            );

        Event::assertDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('disallows parties with null kind ids if not an aggregate financial scorecard', function () {
        Event::fake(ApplicationCalculatorWasUpdated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for($application = Models\Application::factory()->for($user, 'owner'))
            ->has(Models\Business::factory()->for($application))
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'parties' => [
                [
                    'id' => null,
                    'kind' => [
                        'id' => null,
                        'name' => null,
                    ],
                    'name' => 'Not a consolidated group',
                ],
            ],
            'input' => [
                'businessName' => "Ben's Crayon Emporium",
                'businessId' => 'some business id',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'description' => 'some calculator description',
                'toYear' => '2024',
                'periods' => [
                    [
                        'year' => '2024',
                        'dataType' => DataType::Interim->value,
                        'numberOfMonths' => '1',
                        'operatingRevenue' => '0',
                        'costOfGoodsSold' => '0',
                        'netProfitBeforeTax' => '0',
                        'taxPaid' => '0',
                        'interestPaid' => '0',
                        'depreciationAmount' => '0',
                        'ownersSalaryAdjustments' => '0',
                        'dividends' => '0',
                    ],
                ],
            ],
        ])
            ->assertUnprocessable()
            ->assertValidationFields(
                'parties.0.kind.id',
            );

        Event::assertNotDispatched(ApplicationCalculatorWasUpdated::class);
    });

    it('allows updating aggregate rule as long as input is not present', function () {
        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()->financialScorecard()->withAggregateChildren()->for(
            Models\Application::factory()->owned($user)
        )->create();

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'input' => null,
        ])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->input->not->toBeNull()
            );
    });

    /**
     * @param  class-string<\App\Calculators\Data\CalculatorInput>  $inputType
     */
    it('can update an existing application calculator', function (
        array $input,
        CalculatorType $type,
        ?string $dataSource,
        string $inputType,
    ) {
        test()->travelTo('2024-04-10 15:10:00');
        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create([
                'type' => $type->value,
                'input' => null,
            ]);

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => $type->value,
            'input' => $input,
            'dataSource' => $dataSource,
        ])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
                    ->and($response->json())
                    ->type->toBe($type->value)
                    ->dataSource->toBe($dataSource)
                    ->input->toMatchArray($inputType::from($input)->toArray())
            );
    })->with([
        'Financial Scorecard' => [
            [
                'businessName' => "Mike's Crayon Emporium",
                'businessId' => 'some business id',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'description' => 'some calculator description',
                'toYear' => '2024',
                'periods' => [
                    [
                        'year' => '2024',
                        'dataType' => DataType::Interim->value,
                        'numberOfMonths' => '1',
                        'operatingRevenue' => '0',
                        'costOfGoodsSold' => '0',
                        'netProfitBeforeTax' => '0',
                        'taxPaid' => '0',
                        'interestPaid' => '0',
                        'depreciationAmount' => '0',
                        'ownersSalaryAdjustments' => '0',
                        'dividends' => '0',
                    ],
                ],
            ],
            CalculatorType::FinancialScorecard,
            DataSource::All->value,
            Scorecard::class,
        ],
        'Financial Scorecard with Collected Periods' => [
            [
                'businessName' => "Mike's Crayon Emporium",
                'businessId' => 'some business id',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'description' => 'some calculator description',
                'toYear' => '2024',
                'periods' => [
                    [
                        'year' => '2024',
                        'dataType' => DataType::Interim->value,
                        'numberOfMonths' => '1',
                        'operatingRevenue' => '0',
                        'costOfGoodsSold' => '0',
                        'netProfitBeforeTax' => '0',
                        'taxPaid' => '0',
                        'interestPaid' => '0',
                        'depreciationAmount' => '0',
                        'ownersSalaryAdjustments' => '0',
                        'dividends' => '0',
                    ],
                ],
                'collectedPeriods' => [
                    [
                        'year' => '2023',
                        'dataType' => DataType::Interim->value,
                        'numberOfMonths' => '1',
                        'operatingRevenue' => '0',
                        'costOfGoodsSold' => '0',
                        'netProfitBeforeTax' => '0',
                        'taxPaid' => '0',
                        'interestPaid' => '0',
                        'depreciationAmount' => '0',
                        'ownersSalaryAdjustments' => '0',
                        'dividends' => '0',
                    ],
                ],
            ],
            CalculatorType::FinancialScorecard,
            DataSource::Manual->value,
            Scorecard::class,
        ],
        'Financial Scorecard with Income Expense Adjustments and Amortisation' => [
            [
                'businessName' => "Mike's Crayon Emporium",
                'businessId' => 'some business id',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'description' => 'some calculator description',
                'toYear' => '2024',
                'incomeExpenseAdjustments' => [
                    [
                        'id' => 'income-adjustment-1',
                        'description' => 'my first income adjustment',
                        'periods' => [
                            [
                                'year' => '2025',
                                'amount' => '90',
                            ],
                            [
                                'year' => '2024',
                                'amount' => '10',
                            ],
                        ],
                    ],
                    [
                        'id' => 'income-adjustment-2',
                        'description' => 'my second income adjustment',
                        'periods' => [
                            [
                                'year' => '2025',
                                'amount' => '20',
                            ],
                            [
                                'year' => '2024',
                                'amount' => '10',
                            ],
                        ],
                    ],
                ],
                'periods' => [
                    [
                        'year' => '2024',
                        'dataType' => DataType::Interim->value,
                        'numberOfMonths' => '1',
                        'operatingRevenue' => '0',
                        'costOfGoodsSold' => '0',
                        'netProfitBeforeTax' => '0',
                        'taxPaid' => '0',
                        'interestPaid' => '0',
                        'depreciationAmount' => '0',
                        'amortisationAmount' => '0',
                        'ownersSalaryAdjustments' => '0',
                        'dividends' => '0',
                    ],
                ],
            ],
            CalculatorType::FinancialScorecard,
            null,
            Scorecard::class,
        ],
        'Financial Scorecard with Income Expense Adjustments and Amortisation' => [
            [
                'businessName' => "Mike's Crayon Emporium",
                'businessId' => 'some business id',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'description' => 'some calculator description',
                'toYear' => '2024',
                'incomeExpenseAdjustments' => [
                    [
                        'id' => 'income-adjustment-1',
                        'description' => 'my first income adjustment',
                        'periods' => [
                            [
                                'year' => '2025',
                                'amount' => '90',
                            ],
                            [
                                'year' => '2024',
                                'amount' => '10',
                            ],
                        ],
                    ],
                    [
                        'id' => 'income-adjustment-2',
                        'description' => 'my second income adjustment',
                        'periods' => [
                            [
                                'year' => '2025',
                                'amount' => '20',
                            ],
                            [
                                'year' => '2024',
                                'amount' => '10',
                            ],
                        ],
                    ],
                ],
                'periods' => [
                    [
                        'year' => '2024',
                        'dataType' => DataType::Interim->value,
                        'numberOfMonths' => '1',
                        'operatingRevenue' => '0',
                        'costOfGoodsSold' => '0',
                        'netProfitBeforeTax' => '0',
                        'taxPaid' => '0',
                        'interestPaid' => '0',
                        'depreciationAmount' => '0',
                        'amortisationAmount' => '0',
                        'totalIncomeExpenseAdjustments' => '20',
                        'ownersSalaryAdjustments' => '0',
                        'dividends' => '0',
                    ],
                ],
            ],
            CalculatorType::FinancialScorecard,
            null,
            Scorecard::class,
        ],
        'BAS Calculator' => [
            [
                'fiscalQuarters' => [
                    [
                        'endDate' => '2023-06-30',
                        'totalSalesExGst' => '0',
                        'gstOnSales' => '0',
                        'totalPurchasesExGst' => '0',
                        'gstOnPurchases' => '0',
                        'adjustments' => '0',
                        'salariesAndWages' => '0',
                    ],
                ],
            ],
            CalculatorType::BusinessActivityStatement,
            null,
            BasCalculatorInput::class,
        ],
        'BAS Calculator With no Description' => [
            [
                'name' => '',
                'description' => '',
                'fiscalQuarters' => [
                    [
                        'endDate' => '2023-06-30',
                        'totalSalesExGst' => '0',
                        'gstOnSales' => '0',
                        'totalPurchasesExGst' => '0',
                        'gstOnPurchases' => '0',
                        'adjustments' => '0',
                        'salariesAndWages' => '0',
                    ],
                ],
            ],
            CalculatorType::BusinessActivityStatement,
            null,
            BasCalculatorInput::class,
        ],
        'Statement of Position' => [
            [
                'applicants' => [
                    [
                        'name' => 'Michael Dyrynda',
                        'applicantType' => ApplicantType::People->value,
                        'identifier' => 903110920857751552,
                    ],
                ],
                'description' => 'My statement of position',
                'cash' => [],
                'business' => [],
                'investment' => [],
                'property' => [],
                'vehicle' => [],
                'other' => [],
            ],
            CalculatorType::StatementOfPosition,
            null,
            Input::class,
        ],
        'Statement of Position With no Description' => [
            [
                'description' => '',
                'applicants' => [
                    [
                        'name' => 'Michael Dyrynda',
                        'applicantType' => ApplicantType::People->value,
                        'identifier' => 903110920857751552,
                    ],
                ],
                'cash' => [],
                'business' => [],
                'investment' => [],
                'property' => [],
                'vehicle' => [],
                'other' => [],
            ],
            CalculatorType::StatementOfPosition,
            null,
            Input::class,
        ],
        'Weighted Average Lease Expiry' => [
            [
                'name' => 'Wale Calculator',
                'description' => 'My weighted average lease expiry',
                'leases' => [
                    [
                        'address' => '123 Fake Street',
                        'lettableArea' => '100',
                        'annualRent' => '1000',
                        'remainingTerm' => '1',
                    ],
                ],
            ],
            CalculatorType::WeightedAverageLeaseExpiry,
            null,
            WaleInput::class,
        ],
        'Weighted Average Lease Expiry no Description or Leases' => [
            [
                'name' => 'Wale Calculator',
                'description' => '',
                'leases' => [],
            ],
            CalculatorType::WeightedAverageLeaseExpiry,
            null,
            WaleInput::class,
        ],
        'Weighted Average Lease Expiry with null Leases' => [
            [
                'name' => 'Wale Calculator',
                'description' => 'Cool beans',
                'leases' => [
                    [
                        'address' => null,
                        'lettableArea' => null,
                        'annualRent' => null,
                        'remainingTerm' => null,
                    ],
                ],
            ],
            CalculatorType::WeightedAverageLeaseExpiry,
            null,
            WaleInput::class,
        ],
    ]);

    it('aggregates the parent financial scorecard when a child is updated', function () {
        Event::fake(FinancialScorecardWasAggregated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $parent = Models\Calculator::factory()
            ->financialScorecard()
            ->withAggregateChildren()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create();

        $child = Models\Calculator::find($parent->aggregate_children[0]);

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $parent->application,
            'calculator' => $child,
        ]), [])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(CalculatorData::class)
            );

        Event::assertDispatched(fn (FinancialScorecardWasAggregated $event) => $event->calculator->is($parent));
    });

    it('persists an amortisation calculator schedule on update', function () {
        Queue::fake([
            CreateFoldersForApplication::class,
            SyncTRODataToNodifiCrm::class,
        ]);

        Passport::actingAs($user = $this->resolveActor('user'));

        /** @var \App\Models\Application\Calculator */
        $calculator = Models\Calculator::factory()
            ->amortisation(Date::parse('2024-08-06'))
            ->for(Models\Application::factory()->owned($user))
            ->create();

        /** @var \Illuminate\Support\Collection<int, \App\Models\Application\AmortisationSchedule> */
        $schedule = $calculator->amortisationSchedule()->saveMany(
            AmortisationCalculator::fromInput($calculator->input->toInput())->schedule->map->toModel()
        );

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => CalculatorType::AmortisationCalculator,
            'input' => array_merge($calculator->input->toArray(), [
                'estimatedSettlementDate' => '2024-09-06',
            ]),
        ])->assertOk();

        expect($calculator->refresh()->amortisationSchedule->count())->toBe(60);

        $firstPayment = $schedule->first();

        expect($calculator->amortisationSchedule->first())
            ->payment_date->toDateString()->toBe('2024-10-06')
            ->period->toBe(1)
            ->principal->toBe($firstPayment->principal)
            ->interest->toBe($firstPayment->interest)
            ->remaining_principal->toBe($firstPayment->remaining_principal)
            ->running_balance->toBe($firstPayment->running_balance)
            ->amount->toBe($firstPayment->amount)
            ->additional_payment_amount->toBe($firstPayment->additional_payment_amount)
            ->additional_payment_includes_regular->toBe($firstPayment->additional_payment_includes_regular);
    });

    it('listens for an amortisation calculator update', function () {
        Event::fake(ApplicationCalculatorWasUpdated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->amortisation(Date::parse('2024-08-06'))
            ->for(Models\Application::factory()->owned($user))
            ->create();

        $calculator->amortisationSchedule()->saveMany(
            AmortisationCalculator::fromInput($calculator->input->toInput())->schedule->map->toModel()
        );

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'type' => CalculatorType::AmortisationCalculator,
            'input' => array_merge($calculator->input->toArray(), [
                'estimatedSettlementDate' => '2024-09-06',
            ]),
        ])->assertOk();

        expect($calculator->amortisationSchedule()->count())->toBe(60);

        Event::assertListening(
            ApplicationCalculatorWasUpdated::class,
            PersistAmortisationSchedule::class,
        );
    });

    it('disallows updating a financial scorecard if periods is empty', function () {
        Event::fake(ApplicationCalculatorWasUpdated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->for($user, 'owner'))
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        patchJson(route('api.v2.applications.forms.calculators.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'input' => [
                'businessName' => "Vianca's Corporation",
                'businessId' => 'some business id',
                'numberOfPeriods' => '0',
                'periodType' => PeriodType::Financial->value,
                'description' => 'some calculator description',
                'toYear' => '2025',
                'periods' => [],
            ],
            'dataSource' => DataSource::Manual->value,
        ])
            ->assertJsonFragment([
                'input.periods' => ['The Financial Scorecard must have at least one period.'],
            ])
            ->assertUnprocessable()
            ->assertValidationFields(
                'input.periods'
            );

        Event::assertNotDispatched(ApplicationCalculatorWasUpdated::class);
    });
});

describe('Delete application calculators', function () {
    it('authorises deleting a calculator for an application', function () {
        $calculator = Models\Calculator::factory()->create();

        deleteJson(route('api.v2.applications.forms.calculators.destroy', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]))->assertUnauthorized();
    });

    it('prevents deleting a calculator the user cannot access', function () {
        Passport::actingAs($this->resolveActor('user'));

        $calculator = Models\Calculator::factory()->for(Models\Application::factory())->create();

        deleteJson(route('api.v2.applications.forms.calculators.destroy', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]))->assertForbidden();
    });

    it('deletes a calculator', function () {
        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->owned($user))
            ->hasAttached($business = Models\Business::factory()->create())
            ->hasAttached($person = Models\Person::factory()->create())
            ->create();

        deleteJson(route('api.v2.applications.forms.calculators.destroy', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]))->assertNoContent();

        assertDatabaseMissing('calculatables', [
            'calculator_id' => $calculator->id,
            'calculatable_type' => 'businesses',
            'calculatable_id' => $business->id,
        ]);

        assertDatabaseHas('businesses', [
            'id' => $business->id,
        ]);

        assertDatabaseMissing('calculatables', [
            'calculator_id' => $calculator->id,
            'calculatable_type' => 'people',
            'calculatable_id' => $person->id,
        ]);

        assertDatabaseHas('people', [
            'id' => $person->id,
        ]);

        assertDatabaseMissing('calculators', [
            'id' => $calculator->id,
        ]);
    });

    it('deletes a financial scorecard calculator', function () {
        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->owned($user))
            ->has(Models\FinancialAnalysis::factory(), 'analysis')
            ->hasAttached($business = Models\Business::factory()->create())
            ->create();

        deleteJson(route('api.v2.applications.forms.calculators.destroy', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]))->assertNoContent();

        assertDatabaseMissing('calculatables', [
            'calculator_id' => $calculator->id,
            'calculatable_type' => 'businesses',
            'calculatable_id' => $business->id,
        ]);

        assertDatabaseHas('businesses', [
            'id' => $business->id,
        ]);

        assertDatabaseMissing('financial_analyses', [
            'calculator_id' => $calculator->id,
        ]);

        assertDatabaseMissing('calculators', [
            'id' => $calculator->id,
        ]);
    });

    it('prevents deleting financial scorecards', function () {
        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->financialScorecard()
            ->for(Models\Application::factory()->owned($user))
            ->create();

        deleteJson(route('api.v2.applications.forms.calculators.destroy', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('calculator');
    });
});
