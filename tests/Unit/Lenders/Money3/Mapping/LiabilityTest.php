<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Liability;
use App\Nodifi\Enum\Kinds\Liability as NodifiLiability;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps liability', function () {
    expect(
        Arr::except(
            Liability::fromModel($this->application->primaryApplicant()->liabilities->first())->toArray(),
            ['owners', 'expenseId']
        )
    )->toMatchSnapshot();
});

it('links to owners', function () {
    $liability = Liability::fromModel($this->application->primaryApplicant()->liabilities->first())->toArray();

    expect(count($liability['owners']))->toEqual(1);
});

it('correctly sets liabilty type', function (callable $liabilityKind, string $expected) {
    $nodifiLiability = $this->application->primaryApplicant()->liabilities->first();
    $nodifiLiability->update([
        'kind_id' => (string) $liabilityKind(),
    ]);

    $liability = Liability::fromModel($this->application->primaryApplicant()->liabilities->first())->toArray();

    expect($liability['liabilityType'])->toBe($expected);
})->with([
    'Other Loan' => [
        fn () => NodifiLiability::otherLoan(), 'Other',
    ],
    'Pay Day Loan' => [
        fn () => NodifiLiability::payDayLoan(), 'Payday Lender',
    ],
    'Unsecured Personal Loan' => [
        fn () => NodifiLiability::unsecuredPersonalLoan(), 'Personal Loan',
    ],
    'Buy Now Pay Later' => [
        fn () => NodifiLiability::buyNowPayLater(), 'Other',
    ],
]);
