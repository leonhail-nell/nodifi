<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\CalculatorData;
use App\Calculators\CalculatorType;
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

it('persists a calculator for an application with input if present', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScoreCard->value,
        'input' => [
            'some' => 'data',
            'was' => 'persisted',
        ],
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScoreCard->value)
                ->input->toBe([
                    'some' => 'data',
                    'was' => 'persisted',
                ]);
        });
});

it('persists a calculator for an application with person if present', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();
    $person = $application->people()->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScoreCard->value,
        'person_id' => $person->id,
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($person) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScoreCard->value)
                ->person->id->toBe($person->id);
        });
});

it('persists a calculator for an application with person only if associated with application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();
    $person = Person::create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScoreCard->value,
        'person_id' => $person->id,
    ])
        ->assertBadRequest()
        ->assertJsonFragment(['fields' => ['person_id']]);
});

it('persists a calculator for an application with business if present', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();
    $business = $application->businesses()->create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScoreCard->value,
        'business_id' => $business->id,
    ])
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($business) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScoreCard->value)
                ->business->id->toBe($business->id);
        });
});

it('persists a calculator for an application with business only if associated with application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $application = Application::factory()->for($user, 'owner')->create();
    $business = Business::create();

    postJson(route('api.v2.applications.forms.calculators.store', $application), [
        'type' => CalculatorType::FinancialScoreCard->value,
        'business_id' => $business->id,
    ])
        ->assertBadRequest()
        ->assertJsonFragment(['fields' => ['business_id']]);
});

it('can update an existing application calculator', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
        ->create([
            'type' => CalculatorType::FinancialScoreCard,
            'input' => [
                'some' => 'data',
                'was' => 'persisted',
            ],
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
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScoreCard->value)
                ->input->toBe([
                    'some' => 'existing',
                    'data' => 'updated',
                ]);
        });
});

it('associates the person if specified', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
        ->create([
            'type' => CalculatorType::FinancialScoreCard,
            'input' => [
                'some' => 'data',
                'was' => 'persisted',
            ],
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
        'person_id' => $person->id,
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScoreCard->value)
                ->input->toMatchArray([
                    'some' => 'data',
                    'was' => 'persisted',
                ])
                ->person->id->toBe($person->id)
                ->person->name->toBe('Test User');
        });
});

it('can only associate person related to the calculator application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
        ->create([
            'type' => CalculatorType::FinancialScoreCard,
            'input' => [
                'some' => 'data',
                'was' => 'persisted',
            ],
        ]);

    $person = Person::create();

    patchJson(route('api.v2.applications.forms.calculators.update', [
        'application' => $calculator->application,
        'calculator' => $calculator,
    ]), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'person_id' => $person->id,
    ])
        ->assertBadRequest()
        ->assertJsonFragment([
            'fields' => ['person_id'],
        ]);
});

it('associates the business if specified', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
        ->create([
            'type' => CalculatorType::FinancialScoreCard,
            'input' => [
                'some' => 'data',
                'was' => 'persisted',
            ],
        ]);

    $business = $calculator->application->businesses()->create([
        'registered_business_name' => 'Testing Emporium',
    ]);

    patchJson(route('api.v2.applications.forms.calculators.update', [
        'application' => $calculator->application,
        'calculator' => $calculator,
    ]), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'business_id' => $business->id,
    ])
        ->assertOk()
        ->tap(function (TestResponse $response) use ($business) {
            expect($response)
                ->toHaveDataStructure(CalculatorData::class)
                ->and($response->json())
                ->type->toBe(CalculatorType::FinancialScoreCard->value)
                ->input->toMatchArray([
                    'some' => 'data',
                    'was' => 'persisted',
                ])
                ->business->id->toBe($business->id)
                ->business->registeredBusinessName->toBe('Testing Emporium');
        });
});

it('can only associate business related to the calculator application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory()->for($user, 'owner'))
        ->create([
            'type' => CalculatorType::FinancialScoreCard,
            'input' => [
                'some' => 'data',
                'was' => 'persisted',
            ],
        ]);

    $business = Business::create();

    patchJson(route('api.v2.applications.forms.calculators.update', [
        'application' => $calculator->application,
        'calculator' => $calculator,
    ]), [
        'type' => CalculatorType::BusinessActivityStatement->value,
        'business_id' => $business->id,
    ])
        ->assertBadRequest()
        ->assertJsonFragment([
            'fields' => ['business_id'],
        ]);
});

it('authorises updating an existing application calculator', function () {
    Passport::actingAs($this->resolveActor('user'));

    $calculator = Models\Application\Calculator::factory()
        ->for(Application::factory())
        ->create([
            'type' => CalculatorType::FinancialScoreCard,
            'input' => [
                'some' => 'data',
                'was' => 'persisted',
            ],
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
