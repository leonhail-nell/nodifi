<?php

declare(strict_types=1);

use App\Data\Applications\ExpenseData;
use App\Models\Application\Expense;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates and returns the correct expenses data', function () {
    $expense = Expense::factory()->withApplication()->create([
        'payment_amount' => null,
        'payment_frequency' => null,
        'financial_institution' => null,
        'to_be_paid_out' => null,
    ]);

    $expenseData = ExpenseData::from($expense);

    $this->assertInstanceOf(ExpenseData::class, $expenseData);
});
