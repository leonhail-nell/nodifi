<?php

declare(strict_types=1);

use App\ApplicationForms\Expenses\Data\Responses\ExpenseData;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns expense data without living expenses', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->people()->save(
        $person = Person::factory()->create([
            'first_name' => 'Bob',
            'middle_name' => null,
            'last_name' => 'Jones',
        ])
    );

    Passport::actingAs($actor);

    $expense1 = Expense::factory()->for(
        Address::factory()->create()
    )->renterPrivate()->create();

    FinancialObject::from($expense1)
        ->attachParty($person);

    getJson(route('api.v2.applications.forms.people.expenses.accommodation', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($expense1) {
            expect($response)->toHaveDataStructureInCollection(ExpenseData::class);

            expect($response->json())
                ->toHaveCount(1)
                ->{0}->id->toBe($expense1->id)
                ->{0}->kind->id->toBe($expense1->kind_id)
                ->{0}->address->not->toBeNull()
                ->{0}->owner->toBe('Bob Jones')
                ->{0}->assignedPeople->toHaveCount(1)
                ->{0}->amount->value->toBe(Money::make($expense1->payment_amount)->toDecimal())
                ->{0}->monthlyAmount->value->toBe($expense1->monthly_amount->toDecimal())
                ->{0}->frequency->toBe($expense1->payment_frequency);
        });
});

it('handles expenses with null amount', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->people()->save(
        $person = Person::factory()->create()
    );

    $garbageExpense = Expense::factory()->employerProvided()->create([
        'payment_amount' => null,
    ]);

    FinancialObject::from($garbageExpense)
        ->attachParty($person);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.accommodation', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($garbageExpense) {
            expect($response->json())
                ->toHaveCount(1)
                ->{0}->id->toBe($garbageExpense->id)
                ->{0}->amount->value->toBe('0.00')
                ->{0}->monthlyAmount->value->toBe('0.00');
        });
});

it('does not return expenses not attached to person', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->people()->save(
        $person = Person::factory()->create()
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.accommodation', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->toHaveCount(0);
        });
});
