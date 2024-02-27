<?php

declare(strict_types=1);

use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Expense as KindsExpense;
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

it('gets expense shared payment amount', function (?int $amount, float $expected) {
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
