<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\SelfEmployment as CurrentSelfEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous\SelfEmployment as PreviousSelfEmployment;
use App\Lenders\Integrations\FinanceOne\Enum\EntityType;
use App\Models\Application\Address;
use App\Models\Application\Income;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps self employed employment', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes()->save(
        Income::factory()->secondarySelfEmployed()->make([
            'start_date' => '2011-02-21',
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
            ],
            'job_title' => 'Dev',
            'business_name' => 'Test Company',
            'abn' => '19125415321',
            'nature_of_business' => 'IT',
            'income_situation' => $incomeSituation,
            'end_date' => $endDate,
        ])
    );

    $selfEmployed = $class::fromIncome($income)->toArray();

    expect(
        Arr::except(
            $selfEmployed,
            ['entity.address']
        )
    )->toMatchSnapshot();

    expect($selfEmployed['entity']['address'])->toBeObject();
    expect((array) $selfEmployed['entity']['address'])->toBeEmpty();
})->with('employmentProvider');

it('set the address if self employed income has address', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes()->save(
        Income::factory()->secondarySelfEmployed()->make([
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
            ],
            'income_situation' => $incomeSituation,
            'end_date' => $endDate,
        ])
    );

    Address::factory()->create()->incomes()->save($income);

    expect($class::fromIncome($income)->toArray()['entity']['address'])->not->toBeEmpty();
})->with('employmentProvider');

it('set the entity if income is self employed', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes()->save(
        Income::factory()->secondarySelfEmployed()->make([
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
            ],
            'income_situation' => $incomeSituation,
            'end_date' => $endDate,
        ])
    );

    Address::factory()->create()->incomes()->save($income);

    expect($class::fromIncome($income)->toArray()['entity'])->not->toBeEmpty();
})->with('employmentProvider');

it('set the address to null if self employed income has no address', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes()->save(
        Income::factory()->secondarySelfEmployed()->make([
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
            ],
            'income_situation' => $incomeSituation,
            'end_date' => $endDate,
        ])
    );

    expect($class::fromIncome($income)->toArray()['entity']['address'])->toBeObject();
    expect((array) $class::fromIncome($income)->toArray()['entity']['address'])->toBeEmpty();
})->with('employmentProvider');

it('set the end date to null if current income', function () {
    $income = $this->application->incomes()->save(
        Income::factory()->secondarySelfEmployed()->make([
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
            ],
            'income_situation' => 'current',
            'end_date' => '2022-12-11',
        ])
    );

    expect(CurrentSelfEmployment::fromIncome($income)->toArray()['endDate'])->toBeNull();
});

it('returns nature of business in occupation if self employed', function () {
    $income = $this->application->incomes()->save(
        Income::factory()->secondarySelfEmployed()->make([
            'lender' => [
                'financeOne' => [
                    'entityType' => EntityType::soleTrader(),
                ],
            ],
            'income_situation' => 'current',
            'end_date' => '2022-12-11',
            'job_title' => 'Dev',
            'business_name' => 'Test Company',
            'abn' => '19125415321',
            'nature_of_business' => 'IT',
        ])
    );

    expect(CurrentSelfEmployment::fromIncome($income)->toArray()['occupation'])->toBe($income->nature_of_business);
});

dataset('employmentProvider', function () {
    return [
        'Current Income' => ['current', null, CurrentSelfEmployment::class],
        'Previous Income' => ['previous', '2021-02-01', PreviousSelfEmployment::class],
    ];
});
