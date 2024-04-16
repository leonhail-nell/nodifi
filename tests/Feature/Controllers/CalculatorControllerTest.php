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
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models as Models;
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

    $application = Application::factory()->has(
        Models\Application\Calculator::factory()->times(3)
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

    $application = Application::factory()->has(
        Models\Application\Calculator::factory()->times(3)
    )->create();

    getJson(
        route('api.v2.applications.forms.calculators.index', $application),
    )->assertForbidden();
});

it('authorises viewing a calculator', function () {
    Passport::actingAs($this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory())
        ->create();

    getJson(route('api.v2.applications.forms.calculators.show', [
        'application' => $calculator->application,
        'calculator' => $calculator,
    ]))->assertForbidden();
});

it('retrieves a calculator', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
        ->create();

    getJson(route('api.v2.applications.forms.calculators.show', [
        'application' => $calculator->application,
        'calculator' => $calculator,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(CalculatorData::class);
        });
});

it('persists a calculator for an application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();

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
                ->input->toBeNull();
        });
});

it('authorises persisting a calculator for an application', function () {
    Passport::actingAs($this->resolveActor('user'));

    $application = Application::factory()->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'input' => null,
    ])->assertForbidden();
});

it('persists a calculator for an application with person if present', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();
    $person = $application->people()->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScorecard->value,
        'people' => [$person->id],
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($person) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScorecard->value)
                ->people->{0}->id->toBe($person->id);
        });
});

it('persists a calculator for an application with person only if associated with application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();
    $person = Person::create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScorecard->value,
        'people' => [$person->id],
    ])
        ->assertBadRequest()
        ->assertJsonFragment(['fields' => ['people.0']]);
});

it('persists a calculator for an application with business if present', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();
    $business = $application->businesses()->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScorecard->value,
        'businesses' => [$business->id],
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($business) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScorecard->value)
                ->businesses->{0}->id->toBe($business->id);
        });
});

it('persists a calculator for an application with business only if associated with application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();
    $business = Business::create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScorecard->value,
        'businesses' => [$business->id],
    ])
        ->assertBadRequest()
        ->assertJsonFragment(['fields' => ['businesses.0']]);
});

it('associates the person if specified', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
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
        'people' => [$person->id],
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person, $calculator) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScorecard->value)
                ->input->toMatchArray($calculator->input->toArray())
                ->people->{0}->id->toBe($person->id)
                ->people->{0}->name->toBe('Test User');
        });
});

it('can only associate person related to the calculator application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
        ->create([
            'type' => CalculatorType::FinancialScorecard,
        ]);

    $person = Person::create();

    patchJson(route('api.v2.applications.forms.calculators.update', [
        'application' => $calculator->application,
        'calculator' => $calculator,
    ]), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'people' => [$person->id],
    ])
        ->assertBadRequest()
        ->assertJsonFragment([
            'fields' => ['people.0'],
        ]);
});

it('associates the business if specified', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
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
        'businesses' => [$business->id],
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) use ($business, $calculator) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScorecard->value)
                ->input->toMatchArray($calculator->input->toArray())
                ->businesses->{0}->id->toBe($business->id)
                ->businesses->{0}->registeredBusinessName->toBe('Testing Emporium');
        });
});

it('can only associate business related to the calculator application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
        ->create([
            'type' => CalculatorType::FinancialScorecard,
        ]);

    $business = Business::create();

    patchJson(route('api.v2.applications.forms.calculators.update', [
        'application' => $calculator->application,
        'calculator' => $calculator,
    ]), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'businesses' => [$business->id],
    ])
        ->assertBadRequest()
        ->assertJsonFragment([
            'fields' => ['businesses.0'],
        ]);
});

it('authorises updating an existing application calculator', function () {
    Passport::actingAs($this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory())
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

it('detaches people and businesses if an empty input is provided', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
        ->create([
            'type' => CalculatorType::FinancialScorecard,
        ]);

    $calculator->people()->save(Person::factory()->make());
    $calculator->businesses()->save(Business::factory()->make());

    patchJson(route('api.v2.applications.forms.calculators.update', [
        'application' => $calculator->application,
        'calculator' => $calculator,
    ]), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'people' => [],
        'businesses' => [],
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->people->toBeEmpty()
                ->businesses->toBeEmpty();
        });
});

/**
 * @param  class-string<\App\Calculators\Data\CalculatorInput>  $inputType
 */
it('persists a calculator for an application with input if present', function (
    array $input,
    CalculatorType $type,
    string $inputType,
) {
    test()->travelTo('2024-04-10 15:10:00');

    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => $type->value,
        'input' => $input,
    ])
        ->assertCreated()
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

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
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
