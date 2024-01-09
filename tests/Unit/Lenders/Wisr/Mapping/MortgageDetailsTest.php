<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails\Property\MortgageDetails;
use App\Nodifi\Enum\Values\Lookups\Wisr\Frequency;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly maps a mortgage detail object', function () {
    expect(
        MortgageDetails::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()
                ->assets->first->isProperty()
                ->liabilities->first()
        )->toArray()
    )->toMatchSnapshot();
});

it('computes repayment amount correctly', function (float $actualAmount, float $expectedAmount, string $actualFrequency, string $expectedFrequency) {
    $liability = $this->traveler->getApplication()->getPrimaryPerson()
        ->assets->first->isProperty()
        ->liabilities->first();

    $liability->expenses->first()->update([
        'payment_amount' => $actualAmount,
        'payment_frequency' => $actualFrequency,
    ]);

    tap(
        MortgageDetails::fromModel($liability)->toArray(),
        function (array $serialised) use ($expectedAmount) {
            expect($serialised['repaymentAmount'])->toEqual($expectedAmount);
            expect($serialised['repaymentFrequency'])->toBe(Frequency::monthly()->value);
        }
    );
})->with('repaymentAmountProvider');

dataset('repaymentAmountProvider', function () {
    return [
        'Monthly' => [119442.0, 119442.0, 'Monthly', 'monthly'],
        'Weekly' => [119442.0, 517582.0, 'Weekly', 'weekly'],
        'Fortnightly' => [119442.0, 258791.0, 'Fortnightly', 'fortnightly'],
    ];
});
