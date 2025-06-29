<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Expense;
use App\Models\Application\Expense as NodifiExpense;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps expenses', function () {
    $this->application->expenses->first->isLivingExpenses()->livingExpenses()->delete();
    $this->application->primaryApplicant()->expenses()->delete();

    $this->application->primaryApplicant()->expenses()->save(
        NodifiExpense::factory()->mortgageInvestment()->create()
    );

    expect(
        Expense::fromExpense($this->application->primaryApplicant()->expenses()->first())->toArray()
    )->toMatchSnapshot();
});
