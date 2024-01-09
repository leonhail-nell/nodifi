<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Income;
use App\Lenders\Integrations\Money3\Enum\Frequency;
use App\Models\Application\Income as NodifiIncome;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps income', function () {
    expect(
        Arr::except(
            Income::fromModel($this->application->primaryApplicant()->incomes->first())->toArray(),
            ['owners', 'employmentId']
        )

    )->toMatchSnapshot();
});

it('links to owners', function () {
    $income = Income::fromModel($this->application->primaryApplicant()->incomes->first())->toArray();

    expect(count($income['owners']))->toEqual(1);
});

it('omits employment id when income is not payg', function () {
    $incomeData = $this->application->primaryApplicant()->incomes()->save(
        NodifiIncome::factory()->secondaryAgePension()->make()
    );

    $income = Income::fromModel($incomeData)->toArray();

    $this->assertArrayNotHasKey('employmentId', $income);
});

it('always sets frequency to monthly', function () {
    $income = Income::fromModel($this->application->primaryApplicant()->incomes->first());

    EnumAssertions::assertSameEnum(Frequency::monthly(), $income->frequency);
});

it('correctly computes income amount to monthly', function (string $incomePeriod, float $amount, float $expected) {
    $incomeData = $this->application->primaryApplicant()->incomes->first();
    $incomeData->update([
        'income_period' => $incomePeriod,
        'net_monthly_amount' => $amount,
    ]);

    $income = Income::fromModel($incomeData)->toArray();

    expect($income['amount'])->toBe($expected);
})->with([
    'Weekly' => ['Weekly', 2000.0, 8666.67],
    'Annual' => ['Annual', 25000.0, 2083.33],
    'Fortnightly' => ['Fortnightly', 3500.0, 7583.33],
]);
