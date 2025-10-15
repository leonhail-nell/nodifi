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
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
);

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
        ->electricity()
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
        ->withRawData('bank-statements/all-monthly-decision-metrics')
        ->create()
    );

    $bankStatement2->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/all-monthly-decision-metrics')
        ->create()
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.bank-statements.living.mapped', [
        'application' => $application->guid,
        'bankStatementRequests' => [
            $bankStatement1->id,
            $bankStatement2->id,
        ],
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->mappableRequests->toHaveCount(2)
            ->mappableRequests->{0}->id->toBe($bankStatement1->id)
            ->mappableRequests->{1}->id->toBe($bankStatement2->id)
            ->mappedLivingExpenses->phoneAndInternet->value->toBe('108.64')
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

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1, $person2]));

    $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person2, $application)
        ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
        ->withIndividualSubjects(collect([$person2]));

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.bank-statements.living.mapped', [
        'application' => $application->guid,
        'bankStatementRequests' => [
            $bankStatement1->id,
            $bankStatement2->id,
        ],
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->mappableRequests->toHaveCount(0)
            ->mappedLivingExpenses->phoneAndInternet->value->toBe('0.00')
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
        'bankStatementRequests' => [
            $bankStatement1->id,
        ],
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->mappableRequests->toHaveCount(1)
            ->mappedLivingExpenses->electricity->value->toBe('32.10')
            ->mappedLivingExpenses->phoneAndInternet->value->toBe('54.32')
            ->mappedLivingExpenses->payTvAndStreamingServices->value->toBe('34.78')
            ->mappedLivingExpenses->otherInsurance->value->toBe('56.78')
            ->mappedLivingExpenses->privateSchooling->value->toBe('12.34')
            ->mappedLivingExpenses->motorVehicleMaintenance->value->toBe('23.45')
            ->mappedLivingExpenses->groceriesFoodAndAlcohol->value->toBe('89.01')
            ->mappedLivingExpenses->clothingAndPersonalCare->value->toBe('257.43')
            ->mappedLivingExpenses->medicalAndHealth->value->toBe('78.90')
            ->mappedLivingExpenses->recreationAndEntertainment->value->toBe('187.64')
            ->mappedLivingExpenses->holidaysAndTravel->value->toBe('10.98')
            ->mappedLivingExpenses->gambling->value->toBe('43.21')
            ->mappedLivingExpenses->publicTransportAndParking->value->toBe('76.54')
            ->mappedLivingExpenses->petCare->value->toBe('11.23')
            ->mappedLivingExpenses->otherGeneralLiving->value->toBe('251.31')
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
            ->mappableRequests->toHaveCount(2)
            ->mappableRequests->{0}->title->toBe('180 Days - 01/01/2026 - Person One')
            ->mappableRequests->{1}->title->toBe('365 Days - 01/01/2025 - Person One')
        );
});
