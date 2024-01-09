<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Expense;
use App\Lenders\Integrations\Money3\Enum\ExpenseType;
use App\Models\Application\Expense as NodifiExpense;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps expense', function () {
    $expense = $this->application->expenses()->save(
        NodifiExpense::factory()->mortgageInvestment()->make()
    );

    expect(
        Arr::except(
            Expense::fromModel($expense)->toArray(),
            ['owners', 'id']
        )

    )->toMatchSnapshot();
});

it('links to owners', function () {
    $expense = Expense::fromModel($this->application->expenses->reject->isLivingExpenses()->first())->toArray();

    expect(count($expense['owners']))->toEqual(1);
});

it('correctly maps living expense', function () {
    expect(
        Arr::except(
            Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
                ->setId('001', 'Food and Entertainment')
                ->setAmount(1000)
                ->setExpenseType('Food and Entertainment')
                ->toArray(),
            ['owners']
        )
    )->toMatchSnapshot();
});

it('links living expenses to owners', function () {
    $expense = Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
        ->setId('001', 'Food and Entertainment')
        ->setAmount(1000)
        ->setExpenseType('Food and Entertainment')
        ->toArray();

    expect(count($expense['owners']))->toEqual(1);
    expect($expense['id'])->toBe('{expense-food-and-entertainment-001}');
});

it('correctly sets living expense amount', function () {
    $expense = Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
        ->setAmount(1000);

    expect($expense->amount)->toBeInstanceOf(Money::class);
    expect($expense->amount->toFloat())->toEqual(1000.0);
});

it('correctly sets living expense expense type', function () {
    $expense = Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
        ->setExpenseType('Food and Entertainment');

    expect($expense->expenseType)->toBeInstanceOf(ExpenseType::class);
    EnumAssertions::assertSameEnum(ExpenseType::foodAndEntertainment(), $expense->expenseType);
});

it('correctly sets living expense id', function () {
    $expense = Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
        ->setId('143', 'Test Expense Type');
    expect($expense->id)->toBe('{expense-test-expense-type-143}');
});
