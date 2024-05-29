<?php

declare(strict_types=1);

use App\ApplicationForms\Expenses\Data\Responses\ExpenseData;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Money\Money;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns expense data without living expenses', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    $application->expenses()->saveMany([
        $expense1 = Expense::factory()->employerProvided()->create(),
        $expense2 = Expense::factory()->renterAgent()->create(),
        Expense::factory()->livingExpenses()->withLivingExpenses()->create(),
    ]);

    getJson(route('api.v2.applications.forms.expenses.accommodation', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($expense1, $expense2) {
            expect($response)->toHaveDataStructureInCollection(ExpenseData::class);

            expect($response->json())
                ->toHaveCount(2)
                ->{0}->id->toBe($expense1->id)
                ->{0}->kind->id->toBe($expense1->kind_id)
                ->{0}->amount->value->toBe(Money::make($expense1->payment_amount)->toDecimal())
                ->{0}->monthlyAmount->value->toBe($expense1->monthly_amount->toDecimal())
                ->{0}->frequency->toBe($expense1->payment_frequency)
                ->{1}->id->toBe($expense2->id)
                ->{1}->kind->id->toBe($expense2->kind_id)
                ->{1}->amount->value->toBe(Money::make($expense2->payment_amount)->toDecimal())
                ->{1}->monthlyAmount->value->toBe($expense2->monthly_amount->toDecimal())
                ->{1}->frequency->toBe($expense2->payment_frequency);
        });
});

it('handles expenses with null amount', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    $application->expenses()->saveMany([
        $garbageExpense = Expense::factory()->employerProvided()->create([
            'payment_amount' => null,
        ]),
    ]);

    getJson(route('api.v2.applications.forms.expenses.accommodation', [
        'application' => $application->guid,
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
