<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\Unemployment as CurrentUnemployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous\Unemployment as PreviousUnemployment;
use App\Models\Application\Income;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps unemployed employment', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes()->save(
        Income::factory()->secondarySuperannuation()->make([
            'start_date' => '2012-01-08',
            'end_date' => $endDate,
            'income_situation' => $incomeSituation,
        ])
    );

    expect($class::fromIncome($income)->toArray())->toMatchSnapshot();
})->with('employmentProvider');

it('set the end date to null if current income', function () {
    $income = $this->application->incomes()->save(
        Income::factory()->secondarySuperannuation()->make([
            'end_date' => '2011-01-08',
            'income_situation' => 'current',
        ])
    );

    expect(CurrentUnemployment::fromIncome($income)->toArray()['endDate'])->toBeNull();
});

dataset('employmentProvider', function () {
    return [
        'Current Income' => ['current', null, CurrentUnemployment::class],
        'Previous Income' => ['previous', '2021-02-01', PreviousUnemployment::class],
    ];
});
