<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\Enums\LivingExpenseType;
use App\Models\Application\Application;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Expense;
use App\Models\Application\LivingExpense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('applies the latest bank statement data to the living expenses', function () {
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

    Date::setTestNow('2030-02-02');

    $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person2, $application)
        ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
        ->withIndividualSubjects(collect([$person2]));

    Date::setTestNow('2030-01-01');

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1, $person2]));

    $bankStatement1->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/bank-of-statements-90-days')
        ->create()
    );

    $bankStatement2->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/all-monthly-decision-metrics')
        ->create()
    );

    Passport::actingAs($actor);

    postJson(route('api.v2.applications.enablement.bank-statements.living.auto-apply', [
        'application' => $application->guid,
    ]))
        ->assertNoContent();

    expect($application->expenses->first->isLivingExpense()->livingExpenses->sortBy('type.value')->values()->map(fn ($expense) => [
        'type' => $expense->type,
        'amount' => $expense->amount->toFloat(),
        'frequency' => $expense->frequency->value,
    ])->all())->toEqual([
        [
            'type' => LivingExpenseType::ClothingAndPersonalCare,
            'amount' => 257.43,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::Electricity,
            'amount' => 32.1,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::Gambling,
            'amount' => 43.21,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::GroceriesFoodAndAlcohol,
            'amount' => 89.01,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::HolidaysAndTravel,
            'amount' => 10.98,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::MedicalAndHealth,
            'amount' => 78.9,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::MotorVehicleMaintenance,
            'amount' => 23.45,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::OtherGeneralLiving,
            'amount' => 251.31,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::OtherInsurance,
            'amount' => 56.78,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::PayTvAndStreamingServices,
            'amount' => 34.78,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::PetCare,
            'amount' => 11.23,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::PhoneAndInternet,
            'amount' => 54.32,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::PrivateSchooling,
            'amount' => 12.34,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::PublicTransportAndParking,
            'amount' => 76.54,
            'frequency' => Frequency::monthly()->value,
        ],
        [
            'type' => LivingExpenseType::RecreationAndEntertainment,
            'amount' => 187.64,
            'frequency' => Frequency::monthly()->value,
        ],
    ]);
});

it("applies the latest bank statement data to a single person's living expenses", function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = User::factory()->create())
        ->create();

    $person1 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Person',
        'middle_name' => '',
        'last_name' => 'One',
    ]));
    $person1->expenses()->save(Expense::factory()
        ->livingExpenses()
        ->make()
    );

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

    Date::setTestNow('2030-02-02');

    $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person2, $application)
        ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
        ->withIndividualSubjects(collect([$person2]));

    Date::setTestNow('2030-01-01');

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1, $person2]));

    $bankStatement1->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/bank-of-statements-90-days')
        ->create()
    );

    $bankStatement2->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/all-monthly-decision-metrics')
        ->create()
    );

    Passport::actingAs($actor);

    postJson(route('api.v2.applications.enablement.bank-statements.living.auto-apply', [
        'application' => $application->guid,
        'personId' => $person1->id,
    ]))
        ->assertNoContent();

    expect($application->expenses->first->isLivingExpense())->toBeNull();
    expect($person1->expenses->first->isLivingExpense())->not->toBeNull();
    expect($person2->expenses->first->isLivingExpense())->toBeNull();
});

it('creates living expense records if non exist', function () {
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

    Date::setTestNow('2030-02-02');

    $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person2, $application)
        ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
        ->withIndividualSubjects(collect([$person2]));

    Date::setTestNow('2030-01-01');

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1, $person2]));

    $bankStatement1->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/bank-of-statements-90-days')
        ->create()
    );

    $bankStatement2->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/all-monthly-decision-metrics')
        ->create()
    );

    Passport::actingAs($actor);

    postJson(route('api.v2.applications.enablement.bank-statements.living.auto-apply', [
        'application' => $application->guid,
        'personId' => $person1->id,
    ]))
        ->assertNoContent();

    expect($application->expenses->first->isLivingExpense())->not->toBeNull();
    expect($person1->expenses->first->isLivingExpense())->not->toBeNull();
    expect($person2->expenses->first->isLivingExpense())->toBeNull();
});
