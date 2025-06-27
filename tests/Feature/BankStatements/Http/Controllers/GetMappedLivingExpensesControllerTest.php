<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\Models\Application\Application;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Expense;
use App\Models\Application\LivingExpense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it("maps bank statement values to the application's living expenses", function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = User::factory()->create())
        ->create();

    $expense = $application->expenses()->save(Expense::factory()
        ->livingExpenses()
        ->make()
    );

    $expense->livingExpenses()->save(LivingExpense::factory()
        ->electricityBill()
        ->make()
    );

    $person1 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Person',
        'middle_name' => '',
        'last_name' => 'One',
    ]));

    $person2 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Person',
        'middle_name' => '',
        'last_name' => 'Two',
    ]));

    AddApplicationPart::make($application)
        ->add($person1)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($application)
        ->add($person2)
        ->toLoan()
        ->as(Part::nonBorrowingSpouse())
        ->save();

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1, $person2]));

    $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person2, $application)
        ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
        ->withIndividualSubjects(collect([$person2]));

    $bankStatement1->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/bank-of-statements-90-days')
        ->create()
    );

    $bankStatement2->callbacks()->save(BankStatementCallback::factory()
        ->withRawData()
        ->create()
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.bank-statements.living.mapped', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->toHaveCount(2)
            ->{0}->bankStatementRequestId->toBe($bankStatement1->id)
            ->{0}->phoneAndInternet->value->toBe('1230.58')
            ->{1}->bankStatementRequestId->toBe($bankStatement2->id)
            ->{1}->phoneAndInternet->value->toBe('0.00')
        );
});

it("maps bank statement values to a person's living expenses when a `personId` is supplied", function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = User::factory()->create())
        ->create();

    $expense = $application->expenses()->save(Expense::factory()
        ->livingExpenses()
        ->make()
    );

    $expense->livingExpenses()->save(LivingExpense::factory()
        ->electricityBill()
        ->make()
    );

    $person1 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Person',
        'middle_name' => '',
        'last_name' => 'One',
    ]));

    $person2 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Person',
        'middle_name' => '',
        'last_name' => 'Two',
    ]));

    AddApplicationPart::make($application)
        ->add($person1)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($application)
        ->add($person2)
        ->toLoan()
        ->as(Part::nonBorrowingSpouse())
        ->save();

    $personExpense = $person1->expenses()->save(Expense::factory()
        ->livingExpenses()
        ->make()
    );

    $personExpense->livingExpenses()->save(LivingExpense::factory()
        ->electricityBill()
        ->make([
            'amount' => 400,
        ])
    );

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1, $person2]));

    $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person2, $application)
        ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
        ->withIndividualSubjects(collect([$person2]));

    $bankStatement1->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/bank-of-statements-90-days')
        ->create()
    );

    $bankStatement2->callbacks()->save(BankStatementCallback::factory()
        ->withRawData()
        ->create()
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.bank-statements.living.mapped', [
        'application' => $application->guid,
        'personId' => $person1->id,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->{0}->bankStatementRequestId->toBe($bankStatement1->id)
            ->{0}->phoneAndInternet->value->toBe('1230.58')
        );
});

it('does not include bank statement requests without a callback in the response', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = User::factory()->create())
        ->create();

    $person1 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Person',
        'middle_name' => '',
        'last_name' => 'One',
    ]));

    $person2 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Person',
        'middle_name' => '',
        'last_name' => 'Two',
    ]));

    AddApplicationPart::make($application)
        ->add($person1)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($application)
        ->add($person2)
        ->toLoan()
        ->as(Part::nonBorrowingSpouse())
        ->save();

    BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1, $person2]));

    BankStatementRequest::sendToIndividualOnApplication($person2, $application)
        ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
        ->withIndividualSubjects(collect([$person2]));

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.bank-statements.living.mapped', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->toHaveCount(0)
        );
});

it('maps all decision metrics', function () {
    $application = Application::factory()
        ->owned($actor = User::factory()->create())
        ->create();

    $person1 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Person',
        'middle_name' => '',
        'last_name' => 'One',
    ]));

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1]));

    $bankStatement1->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/all-monthly-decision-metrics')
        ->create()
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.bank-statements.living.mapped', [
        'application' => $application->guid,
        'personId' => $person1->id,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->bankStatementRequestId->toBe($bankStatement1->id)
            ->{0}->electricity->value->toBe('32.10')
            ->{0}->phoneAndInternet->value->toBe('54.32')
            ->{0}->payTvAndStreamingServices->value->toBe('34.78')
            ->{0}->otherInsurance->value->toBe('56.78')
            ->{0}->privateSchooling->value->toBe('12.34')
            ->{0}->motorVehicleMaintenance->value->toBe('23.45')
            ->{0}->groceriesFoodAndAlcohol->value->toBe('89.01')
            ->{0}->clothingAndPersonalCare->value->toBe('257.43')
            ->{0}->medicalAndHealth->value->toBe('78.90')
            ->{0}->recreationAndEntertainment->value->toBe('187.64')
            ->{0}->holidaysAndTravel->value->toBe('10.98')
            ->{0}->gambling->value->toBe('43.21')
            ->{0}->publicTransportAndParking->value->toBe('76.54')
            ->{0}->petCare->value->toBe('11.23')
            ->{0}->otherGeneralLiving->value->toBe('251.31')
        );
});

it('returns bank statements most recent first', function () {
    Date::setTestNow('2025-01-01');

    $application = Application::factory()
        ->owned($actor = User::factory()->create())
        ->create();

    $person1 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Person',
        'middle_name' => '',
        'last_name' => 'One',
    ]));

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1]));

    $bankStatement1->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/bank-of-statements-90-days')
        ->create()
    );

    Date::setTestNow('2026-01-01');

    $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
        ->withIndividualSubjects(collect([$person1]));

    $bankStatement2->callbacks()->save(BankStatementCallback::factory()
        ->withRawData()
        ->create()
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.bank-statements.living.mapped', [
        'application' => $application->guid,
        'personId' => $person1->id,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->toHaveCount(2)
            ->{0}->title->toBe('180 Days - 01/01/2026 - Person One')
            ->{1}->title->toBe('365 Days - 01/01/2025 - Person One')
        );
});
