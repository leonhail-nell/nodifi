<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps applicant', function () {
    $individual = Individual::fromPerson($this->application->primaryApplicant())->toArray();

    expect(
        Arr::except(
            $individual,
            ['residential.postal.address']
        )
    )->toMatchSnapshot();
});

it('correctly maps benefit and income type', function () {
    $this->application->primaryApplicant()->incomes()->delete();

    $this->application->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::familyTaxBenefit(),
            'start_date' => '2011-01-08',
            'end_date' => null,
            'income_situation' => 'current',
        ])
    );

    $individual = Individual::fromPerson($this->application->primaryApplicant())->toArray();

    $this->assertNotEmpty($individual['employment']['current']['benefits']);
    $this->assertSame('benefit_family_tax', $individual['employment']['current']['benefits'][0]['benefitType']);
    $this->assertSame('benefit_family_tax', $individual['incomes'][0]['type']);
});

it('excludes expenses that has liabilities', function () {
    $this->application->expenses->first->isLivingExpenses()->livingExpenses()->delete();
    $this->application->primaryApplicant()->expenses()->delete();

    $this->application->primaryApplicant()->expenses()->saveMany([
        Expense::factory()->carLoan()->make([
            'payment_amount' => 2000,
        ]),
        Expense::factory()->lineOfCreditSecured()->make([
            'payment_amount' => 2000,
        ]),
        $expense = Expense::factory()->creditCard()->make([
            'payment_amount' => 6000,
        ]),
    ]);

    $expense->liabilities()->attach(Liability::factory()->creditCard()->create());

    $individual = Individual::fromPerson($this->application->primaryApplicant())->toArray();

    expect(count($individual['expenses']))->toBe(2);
});

it('doesnt doubled up the expenses in liabilities', function () {
    $this->application->expenses->first->isLivingExpenses()->livingExpenses()->delete();
    $this->application->primaryApplicant()->expenses()->delete();
    $this->application->primaryApplicant()->liabilities()->delete();

    $this->application->primaryApplicant()->liabilities()->save(
        $liability = Liability::factory()->carLoan()->make(),
    );

    $this->application->primaryApplicant()->expenses()->saveMany([
        $expense = Expense::factory()->carLoan()->make([
            'payment_amount' => 2000,
        ]),
        Expense::factory()->creditCard()->make([
            'payment_amount' => 6000,
        ]),
    ]);

    $expense->liabilities()->attach($liability);

    $individual = Individual::fromPerson($this->application->primaryApplicant())->toArray();

    expect($individual['expenses'][0]['value'])->toBe('6000.00');
    expect($individual['liabilities']['general'][0]['monthlyPayment'])->toBe('2000.00');
});
