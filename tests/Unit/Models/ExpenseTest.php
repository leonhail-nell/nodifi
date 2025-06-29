<?php

declare(strict_types=1);

use App\Enums\LivingExpenseType;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\LivingExpense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Expense as KindsExpense;
use App\Nodifi\Enum\Values\Frequency;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies if an expense is related to a person', function (): void {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->create();

    /** @var \App\Models\Application\Person $person */
    $person = $expense->people()->save(
        Person::factory()->make()
    );

    $this->assertTrue($expense->hasPerson($person->getKey()));
    $this->assertFalse($expense->doesntHavePerson($person->getKey()));
});

it('identifies rental expenses', function (?callable $kind, bool $result): void {
    /** @var \App\Models\Application\Expense */
    $expense = Expense::factory()->create([
        'kind_id' => $kind(),
    ]);

    $this->assertSame($result, $expense->isRental());
})->with('rentalExpensesProvider');

it('identifies living expenses', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Expense::make(['kind_id' => $kind()])->isLivingExpenses());
})->with('livingExpensesProvider');

it('gets people expense shared payment amount', function (?int $amount, float $expected) {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->creditCard()->create([
        'payment_amount' => $amount,
    ]);

    $expense->people()->save(
        Person::factory()->make()
    );

    $expense->people()->save(
        Person::factory()->make()
    );

    expect($expense->isShared())->toBeTrue();
    expect($expense->shared_payment_amount)->toBe($expected);
})->with([
    'Null' => [null, 0.0],
    '$0' => [0, 0.0],
    '$2000' => [2000, 1000.0],
    '$123' => [123, 61.5],
]);

it('identifies if an expense has no related liability', function (): void {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->create();

    $expense->liabilities()->save(
        Liability::factory()->make()
    );

    expect($expense->doesntHaveLiability())->toBeFalse();
});

it('gets people expense without shared payment amount', function (?int $amount, float $expected) {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->creditCard()->create([
        'payment_amount' => $amount,
    ]);

    $expense->people()->save(
        Person::factory()->make()
    );

    expect($expense->isShared())->toBeFalse();
    expect($expense->shared_payment_amount)->toBe($expected);
})->with([
    'Null' => [null, 0.0],
    '$0' => [0, 0.0],
    '$2000' => [2000, 2000.0],
    '$123' => [123, 123.0],
]);

it('gets business expense shared payment amount', function (?int $amount, float $expected) {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->creditCard()->create([
        'payment_amount' => $amount,
    ]);

    $expense->businesses()->save(
        Business::factory()->make()
    );

    $expense->businesses()->save(
        Business::factory()->make()
    );

    expect($expense->businesses->count())->toBe(2);
    expect($expense->shared_payment_amount)->toBe($expected);
})->with([
    'Null' => [null, 0.0],
    '$0' => [0, 0.0],
    '$2000' => [2000, 1000.0],
    '$123' => [123, 61.5],
]);

it('gets business expense without shared payment amount', function (?int $amount, float $expected) {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->creditCard()->create([
        'payment_amount' => $amount,
    ]);

    $expense->businesses()->save(
        Business::factory()->make()
    );

    expect($expense->businesses->count())->toBe(1);
    expect($expense->shared_payment_amount)->toBe($expected);
})->with([
    'Null' => [null, 0.0],
    '$0' => [0, 0.0],
    '$2000' => [2000, 2000.0],
    '$123' => [123, 123.0],
]);

it('does split shared payment amount to the sum of related businesses and people', function (?int $amount, float $expected) {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->creditCard()->create([
        'payment_amount' => $amount,
    ]);

    $expense->businesses()->saveMany([
        Business::factory()->make(),
        Business::factory()->make(),
    ]);

    $expense->people()->saveMany([
        Person::factory()->make(),
        Person::factory()->make(),
    ]);

    expect($expense->isShared())->toBeTrue();
    expect($expense->businesses->count())->toBe(2);
    expect($expense->shared_payment_amount)->toBe($expected);
})->with([
    'Null' => [null, 0.0],
    '$0' => [0, 0.0],
    '$2000' => [4000, 1000.0],
    '$123' => [123, 30.75],
]);

it('can retrieve casted living expense information', function () {
    $expense = Expense::factory()
        ->has(LivingExpense::factory()->quarterlyElectricity())
        ->create();

    expect($expense->livingExpenses)
        ->toHaveCount(1)
        ->first()->type->toBe(LivingExpenseType::Electricity)
        ->first()->frequency->value->toBe(Frequency::quarterly()->value)
        ->first()->amount->toFloat()->toBe(356.82)
        ->first()->monthly_amount->toFloat()->toBe(118.94);
});

it('can filter accommodation expenses', function () {
    collect(KindsExpense::toValues())
        ->each(fn ($kind) => Expense::factory()->create([
            'kind_id' => $kind,
        ]));

    expect(Expense::all()->filter->isAccommodationExpense()->pluck('kind_id')->all())->toEqualCanonicalizing([
        KindsExpense::boarder(),
        KindsExpense::employerProvided(),
        KindsExpense::livingWithParents(),
        KindsExpense::renterAgent(),
        KindsExpense::renterPrivate(),
    ]);
});

it('can filter living expenses', function () {
    $expense = Expense::factory()->withLivingExpenses()->create();
    $livingExpense = $expense->livingExpenses->first();

    expect($expense->livingExpenses->first->isType($livingExpense->type)->id)
        ->toBe($livingExpense->id);
});

it('will create a living expense record when expense is created', function () {
    config(['features.create_living_expense.enabled' => true]);
    $expense = Expense::factory()->livingExpenses()->create();

    expect($expense->livingExpenses)->toHaveCount(10);
});

it('will create a living expense record when expense is updated', function () {
    config(['features.create_living_expense.enabled' => true]);
    $expense = Expense::factory()->livingExpenses()->create();

    $expense->update([
        'living_food_and_clothing' => 15.00,
        'living_transport' => 20.00,
        'living_utilities_and_rates' => 30.00,
        'living_lifestyle' => 100.00,
        'living_tv_and_communications' => 10.00,
        'living_child_care_fees' => 0,
        'living_family_maintenance' => 11.00,
        'living_insurance' => 200.00,
        'living_education' => 10.00,
        'living_other_living_expenses' => 300.00,
    ]);

    expect($expense->fresh()->livingExpenses)->toHaveCount(10);
});

it('will not create a living expense record if kind is not living expense', function () {
    config(['features.create_living_expense.enabled' => true]);
    $expense = Expense::factory()->withApplication()->mortgageInvestment()->create();

    expect($expense->livingExpenses)->toHaveCount(0);
});

it('will not create a living expense record if feature is disabled', function () {
    config(['features.create_living_expense.enabled' => false]);

    $expense = Expense::factory()->livingExpenses()->create();

    expect($expense->livingExpenses)->toHaveCount(0);
});

it('can sum living expenses of different types in the new format', function (?array $expenseTypes, float $expected) {
    $expense = Expense::factory()
        ->livingExpenses()
        ->has(LivingExpense::factory()->electricity())
        ->has(LivingExpense::factory()->gas())
        ->has(LivingExpense::factory()->water())
        ->has(LivingExpense::factory()->gambling())
        ->create();

    expect($expense->sumLivingExpenseTypes($expenseTypes)->toFloat())->toBe($expected);
})->with([
    'no specific type' => [null, 800.00],
    'empty types' => [[], 800.00],
    'only utilities' => [[LivingExpenseType::Electricity, LivingExpenseType::Gas, LivingExpenseType::Water], 300.00],
    'gambling' => [[LivingExpenseType::Gambling], 500.00],
]);

dataset('livingExpensesProvider', function () {
    return [
        'Living Expenses' => [fn () => KindsExpense::livingExpenses(), true],
        'Other Expense' => [fn () => KindsExpense::otherExpense(), false],
        'Null' => [fn () => null, false],
    ];
});

dataset('rentalExpensesProvider', function () {
    return [
        'Renter Agent' => [fn () => KindsExpense::renterAgent(), true],
        'Renter Private' => [fn () => KindsExpense::renterPrivate(), true],
        'Living With Parents' => [fn () => KindsExpense::livingWithParents(), false],
        'Null' => [fn () => null, false],
    ];
});
