<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\ExpenseData;
use App\Models\Application\Expense;
use Tests\TenantedTestCase;

class ExpenseDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_expenses_data()
    {
        $expense = Expense::factory()->withApplication()->create([
            'payment_amount' => null,
            'payment_frequency' => null,
            'financial_institution' => null,
            'to_be_paid_out' => null,
        ]);

        $expenseData = ExpenseData::from($expense);

        $this->assertInstanceOf(ExpenseData::class, $expenseData);
    }
}
