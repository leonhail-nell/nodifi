<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Income;
use App\Models\Application\Income as NodifiIncome;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps incomes', function () {
    $this->application->primaryApplicant()->incomes()->delete();

    $this->application->primaryApplicant()->incomes()->save(
        NodifiIncome::factory()->currentPaygEmployment()->create()
    );

    expect(
        Income::fromIncome($this->application->primaryApplicant()->incomes()->first())->toArray()
    )->toMatchSnapshot();
});

it('returns benefit amount if centrelink', function () {
    $this->application->primaryApplicant()->incomes()->delete();

    $this->application->primaryApplicant()->incomes()->save(
        NodifiIncome::factory()->currentPaygEmployment()->create([
            'kind_id' => IncomeKind::agePension(),
            'benefit_amount' => 4000,
            'net_monthly_amount' => 5000,

        ])
    );

    $income = Income::fromIncome($this->application->primaryApplicant()->incomes()->first())->toArray();

    expect($this->application->primaryApplicant()->incomes()->first()->benefit_amount)->toEqual($income['value']);
});

it('returns net monthly amount if centrelink', function () {
    $this->application->primaryApplicant()->incomes()->delete();

    $this->application->primaryApplicant()->incomes()->save(
        NodifiIncome::factory()->currentPaygEmployment()->create([
            'kind_id' => IncomeKind::businessIncome(),
            'benefit_amount' => 4000,
            'net_monthly_amount' => 5000,

        ])
    );

    $income = Income::fromIncome($this->application->primaryApplicant()->incomes()->first())->toArray();

    expect($this->application->primaryApplicant()->incomes()->first()->net_monthly_amount)->toEqual($income['value']);
});

it('returns comment not null if other income', function () {
    $this->application->primaryApplicant()->incomes()->delete();

    $this->application->primaryApplicant()->incomes()->save(
        NodifiIncome::factory()->currentPaygEmployment()->create([
            'kind_id' => IncomeKind::otherIncome(),
        ])
    );

    $income = Income::fromIncome($this->application->primaryApplicant()->incomes()->first())->toArray();

    expect($income['comment'])->not->toBeNull();
});
