<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Loan;
use App\Models\Application\Expense;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps loan', function () {
    expect(Loan::fromLoan($this->application->loan)->toArray())->toMatchSnapshot();
});

it('correctly computes repayment capacity', function () {
    $this->application->primaryApplicant()->incomes->reject->isPrevious()->first()->update([
        'net_monthly_amount' => 15000,
    ]);

    $this->application->primaryApplicant()->incomes->reject->isPrevious()->last()->update([
        'net_monthly_amount' => 25000,
    ]);

    $this->application->primaryApplicant()->expenses()->delete();

    $this->application->primaryApplicant()->expenses()->save(Expense::factory()->create([
        'payment_amount' => 5000,
        'payment_frequency' => 'Monthly',
    ]));

    $this->application->primaryApplicant()->expenses()->save(Expense::factory()->create([
        'payment_amount' => 3500,
        'payment_frequency' => 'Monthly',
    ]));

    $this->application->primaryApplicant()->expenses()->save(Expense::factory()->create([
        'payment_amount' => 4800,
        'payment_frequency' => 'Monthly',
    ]));

    $loan = Loan::fromLoan($this->application->loan)->toArray();

    expect($loan['repaymentCapacity'])->toEqual(26700);
});
