<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Loan;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use Database\Seeders\Tests\FinanceOneCommercialApplicationTestSeeder;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

beforeEach(function () {
    $this->seed(FinanceOneCommercialApplicationTestSeeder::class);

    $this->application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
});

it('correctly computes repayment capacity with shared business expense', function () {
    ($primary = $this->application->primaryBusiness())->incomes->reject->isPrevious()->first()->update([
        'net_monthly_amount' => 15000,
    ]);

    $primary->incomes->reject->isPrevious()->last()->update([
        'net_monthly_amount' => 25000,
    ]);

    $primary->expenses()->delete();
    ($secondary = $this->application->businesses->reject->isPrimaryBusiness()->first())->expenses()->delete();

    $primary->expenses()->save(Expense::factory()->create([
        'payment_amount' => 5000,
        'payment_frequency' => 'Monthly',
    ]));

    $primary->expenses()->save($sharedExpense = Expense::factory()->create([
        'payment_amount' => 3500,
        'payment_frequency' => 'Monthly',
    ]));

    $secondary->expenses()->save($sharedExpense);

    $loan = Loan::fromLoan($this->application->loan)->toArray();

    expect($sharedExpense->businesses()->count())->toEqual(2);
    expect($loan['repaymentCapacity'])->toEqual(18250.0);
});

it('correctly computes repayment capacity without shared business expense', function () {
    ($primary = $this->application->primaryBusiness())->incomes->reject->isPrevious()->first()->update([
        'net_monthly_amount' => 15000,
    ]);

    $primary->incomes->reject->isPrevious()->last()->update([
        'net_monthly_amount' => 25000,
    ]);

    $primary->expenses()->delete();
    ($this->application->businesses->reject->isPrimaryBusiness()->first())->expenses()->delete();

    $primary->expenses()->save(Expense::factory()->create([
        'payment_amount' => 5000,
        'payment_frequency' => 'Monthly',
    ]));

    $primary->expenses()->save(Expense::factory()->create([
        'payment_amount' => 3500,
        'payment_frequency' => 'Monthly',
    ]));

    $loan = Loan::fromLoan($this->application->loan)->toArray();

    expect($loan['repaymentCapacity'])->toEqual(16500.0);
});
