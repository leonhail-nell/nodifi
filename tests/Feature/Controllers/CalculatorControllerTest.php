<?php

declare(strict_types=1);

use App\Calculators\CalculatorData;
use App\Calculators\Data\Bas\BasCalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecard\Data\Scorecard;
use App\Calculators\FinancialScorecard\Enums\DataType;
use App\Calculators\FinancialScorecard\Enums\PeriodType;
use App\Calculators\StatementOfPosition\Data\ApplicantType;
use App\Calculators\StatementOfPosition\Data\Input;
use App\Enums\Kind;
use App\Models\Application as Models;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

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
            'business_legal_name' => 'Craypad',
        ]))
        ->hasAttached(Models\Person::factory([
            'first_name' => 'Benjamin',
            'middle_name' => null,
            'last_name' => 'Zotti',
        ]))
        ->create();

    getJson(route('api.v2.applications.forms.calculators.show', [
        'application' => $calculator->application,
        'calculator' => $calculator,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->isForConsolidatedGroup->toBeFalse()
                ->aggregateChildren->toBeEmpty()
                ->parties->{0}->name->toBe('Craypad')
                ->parties->{1}->name->toBe('Benjamin Zotti');
        });
});

it('creates a calculator for an application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Models\Application::factory()->for($user, 'owner')->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'input' => null,
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::BusinessActivityStatement->value)
                ->input->toBeNull()
                ->isForConsolidatedGroup->toBeTrue()
                ->aggregateChildren->toBeEmpty();
        });
});

it('creates a calculator for a consolidated group with aggregate children', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Models\Application::factory()->for($user, 'owner')->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'input' => null,
        'aggregateChildren' => [
            ($calculator = Models\Calculator::factory()->for($application)->create())->id,
        ],
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($calculator) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->isForConsolidatedGroup->toBeTrue()
                ->aggregateChildren->toMatchArray([
                    $calculator->id,
                ]);
        });
});

it('creates a calculator for a consolidated group with aggregate children only if the business is related', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Models\Application::factory()->for($user, 'owner')->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'input' => null,
        'aggregateChildren' => [
            Models\Calculator::factory()->create()->id,
        ],
    ])
        ->assertBadRequest()
        ->assertJsonFragment(['fields' => ['aggregateChildren.0']]);
});

it('authorises persisting a calculator for an application', function () {
    Passport::actingAs($this->resolveActor('user'));

    $application = Models\Application::factory()->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'input' => null,
    ])->assertForbidden();
});

it('creates a calculator for an application with person if present', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Models\Application::factory()->for($user, 'owner')->create();
    $person = $application->people()->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScorecard->value,
        'parties' => [
            [
                'kind_id' => Kind::Person->value,
                'id' => $person->id,
            ],
        ],
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($person) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScorecard->value)
                ->isForConsolidatedGroup->toBeFalse()
                ->parties->{0}->id->toBe($person->id)
                ->parties->{0}->name->toBe('Person');
        });
});

it('creates a calculator for an application with person only if associated with application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Models\Application::factory()->for($user, 'owner')->create();
    $person = Models\Person::create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScorecard->value,
        'parties' => [
            [
                'kind_id' => Kind::Person->value,
                'id' => $person->id,
            ],
        ],
    ])
        ->assertBadRequest()
        ->assertJsonFragment(['fields' => ['parties.0.id']]);
});

it('creates a calculator for an application with business if present', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Models\Application::factory()->for($user, 'owner')->create();
    $business = $application->businesses()->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScorecard->value,
        'parties' => [
            [
                'kind_id' => Kind::Business->value,
                'id' => $business->id,
            ],
        ],
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($business) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScorecard->value)
                ->isForConsolidatedGroup->toBeFalse()
                ->parties->{0}->id->toBe($business->id)
                ->parties->{0}->name->toBe('Business');
        });
});

it('creates a calculator for an application with business only if associated with application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Models\Application::factory()->for($user, 'owner')->create();
    $business = Models\Business::create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScorecard->value,
        'parties' => [
            [
                'kind_id' => Kind::Business->value,
                'id' => $business->id,
            ],
        ],
    ])
        ->assertBadRequest()
        ->assertJsonFragment(['fields' => ['parties.0.id']]);
});

it('associates the person if specified when updating', function () {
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
                'kind_id' => Kind::Person->value,
                'id' => $person->id,
            ],
        ],
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person, $calculator) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScorecard->value)
                ->isForConsolidatedGroup->toBeFalse()
                ->input->toMatchArray($calculator->input->toArray())
                ->parties->{0}->id->toBe($person->id)
                ->parties->{0}->name->toBe('Test User');
        });
});

it('can only associate person related to the calculator application when updating', function () {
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
                'kind_id' => Kind::Person->value,
                'id' => $person->id,
            ],
        ],
    ])
        ->assertBadRequest()
        ->assertJsonFragment([
            'fields' => ['parties.0.id'],
        ]);
});

it('associates the business if specified when updating', function () {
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
                'kind_id' => Kind::Business->value,
                'id' => $business->id,
            ],
        ],
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) use ($business, $calculator) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScorecard->value)
                ->input->toMatchArray($calculator->input->toArray())
                ->isForConsolidatedGroup->toBeFalse()
                ->people->toBeEmpty()
                ->parties->{0}->id->toBe($business->id)
                ->parties->{0}->name->toBe('Testing Emporium');
        });
});

it('can only associate business related to the calculator application when updating', function () {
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
                'kind_id' => Kind::Business->value,
                'id' => $business->id,
            ],
        ],
    ])
        ->assertBadRequest()
        ->assertJsonFragment([
            'fields' => ['parties.0.id'],
        ]);
});

it('authorises updating an existing application calculator when updating', function () {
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
});

it('detaches people and businesses if an empty input is provided when updating', function () {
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
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->isForConsolidatedGroup->toBeTrue()
                ->parties->toBeEmpty();
        });
});

it('replaces aggregate children when updating', function () {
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
            ($otherCalculator = Models\Calculator::factory()->for($calculator->application)->create())->id,
        ],
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) use ($otherCalculator) {
            expect($response->json())
                ->isForConsolidatedGroup->toBeTrue()
                ->aggregateChildren->toMatchArray([
                    $otherCalculator->id,
                ]);
        });
});

it('replaces aggregate children when updating only if associated with application', function () {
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
        ->assertBadRequest()
        ->assertJsonFragment(['fields' => ['aggregateChildren.0']]);
});

/**
 * @param  class-string<\App\Calculators\Data\CalculatorInput>  $inputType
 */
it('creates a calculator for an application with input if present', function (
    array $input,
    CalculatorType $type,
    string $inputType,
) {
    test()->travelTo('2024-04-10 15:10:00');

    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Models\Application::factory()->for($user, 'owner')->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => $type->value,
        'input' => $input,
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($input, $type, $inputType) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->dump()
                ->type->toBe($type->value)
                ->input->toMatchArray($inputType::from($input)->toArray())
                ->isForConsolidatedGroup->toBeTrue()
                ->aggregateChildren->toBeEmpty();
        });
})->with([
    'Financial Scorecard' => [
        [
            'businessName' => "Ben's Crayon Emporium",
            'businessId' => 'some business id',
            'numberOfPeriods' => '1',
            'periodType' => PeriodType::Financial->value,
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
                    'totalIncomeExpenseAdjustments' => '0',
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
            'description' => 'My statement of position',
            'assets' => [],
            'liabilities' => [],
        ],
        CalculatorType::StatementOfPosition,
        Input::class,
    ],
]);

/**
 * @param  class-string<\App\Calculators\Data\CalculatorInput>  $inputType
 */
it('can update an existing application calculator', function (
    array $input,
    CalculatorType $type,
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
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) use ($input, $type, $inputType) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe($type->value)
                ->input->toMatchArray($inputType::from($input)->toArray());
        });
})->with([
    'Financial Scorecard' => [
        [
            'businessName' => "Ben's Crayon Emporium",
            'businessId' => 'some business id',
            'numberOfPeriods' => '1',
            'periodType' => PeriodType::Financial->value,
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
                    'totalIncomeExpenseAdjustments' => '0',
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
            'description' => 'My statement of position',
            'assets' => [],
            'liabilities' => [],
        ],
        CalculatorType::StatementOfPosition,
        Input::class,
    ],
]);
