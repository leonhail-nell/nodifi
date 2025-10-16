<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\FinancialInstitution as NodifiFinancialInstitution;
use App\Nodifi\Lixi\Enum\FinancialInstitution;
use App\Nodifi\Lixi\Enum\LiabilityType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;
use Illuminate\Support\Arr;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Resource');

it('calculates the monthly repayment amount', function () {
    $liability = new Liability([
        'Repayment' => [
            [
                '@RepaymentAmount' => (float) (500 * 12) / 365,
                '@RepaymentFrequency' => 'Daily',
            ],
            [
                '@RepaymentAmount' => (float) (5000 * 12) / 26,
                '@RepaymentFrequency' => 'Fortnightly',
            ],
            [
                '@RepaymentAmount' => (float) (2500 * 12) / 52,
                '@RepaymentFrequency' => 'Weekly',
            ],
            [
                '@RepaymentAmount' => (float) (1000 * 12) / 4,
                '@RepaymentFrequency' => 'Quarterly',
            ],
        ],
    ]);

    expect($liability->monthlyRepaymentAmount())->toBe(9000.00);
});

it('ignores non controlling owners', function () {
    $liability = new Liability([
        'PercentOwned' => [
            'Owner' => [
                [
                    '@Percent' => 75.00,
                    '@x_Party' => 'ABC_123',
                ],
                [
                    '@Percent' => 25.00,
                    '@x_Party' => 'DEF_456',
                ],
                [
                    '@Percent' => 0.00,
                    '@x_Party' => 'GHI_789',
                ],
            ],
        ],
    ]);

    expect($liability->ownership($liability->percentOwned->owner)->toArray())->toBe([
        'ABC_123' => 75.00,
        'DEF_456' => 25.00,
    ]);
});

it('correctly identifies the liability amount', function (LiabilityType $type, string $field) {
    $liability = new Liability([
        '@Type' => $type->value,
        '@CreditLimit' => 1000.00,
    ]);

    Assert::assertArraySubset([
        $field => 1000.00,
    ], $liability->toNodifi());
})->with('liabilityTypeProvider');

it('identifies a secured mortgage liability', function () {
    $liability = new Liability($this->fixture('secured-liability'));

    expect($liability->isSecuredMortgage())->toBeTrue();
});

it('maps the financial and other institution correctly', function (
    ?FinancialInstitution $financialInstitution,
    ?string $otherFinancialInstitution,
    ?NodifiFinancialInstitution $expectedFin,
    ?string $expectedOtherFin,
) {
    $fixture = with($this->fixture('secured-liability'), function ($fixture) use ($financialInstitution, $otherFinancialInstitution) {
        Arr::set($fixture, 'AccountNumber.@FinancialInstitution', $financialInstitution);
        Arr::set($fixture, 'AccountNumber.@OtherFIName', $otherFinancialInstitution);

        return $fixture;
    });

    expect((new Liability($fixture))->toNodifi())
        ->financial_institution->toBe($expectedFin?->value)
        ->other_institution->toBe($expectedOtherFin);
})->with([
    'Same Nodifi and Lixi value' => [
        FinancialInstitution::pepper(),
        'Pepper',
        fn () => NodifiFinancialInstitution::pepper(),
        'Pepper',
    ],
    'Other value' => [
        FinancialInstitution::other(),
        'Suncorp',
        fn () => NodifiFinancialInstitution::other(),
        'Suncorp',
    ],
    'Transformed Lixi value' => [
        FinancialInstitution::suncorp(),
        'Suncorp',
        fn () => NodifiFinancialInstitution::suncorpMetway(),
        'Suncorp',
    ],
    'Non-nodifi enum' => [
        FinancialInstitution::zagga(),
        'Zagga',
        fn () => NodifiFinancialInstitution::other(),
        'Zagga',
    ],
    'Financial institution is not empty' => [
        FinancialInstitution::pepper(),
        null,
        fn () => NodifiFinancialInstitution::pepper(),
        null,
    ],
    'Different Financial institution to Other institution' => [
        FinancialInstitution::zagga(),
        'Other Fin',
        fn () => NodifiFinancialInstitution::other(),
        'Other Fin (Zagga)',
    ],
    'Empty values' => [
        null,
        null,
        null,
        null,
    ],
]);

dataset('liabilityTypeProvider', function () {
    yield 'Credit Card' => [LiabilityType::creditCard(), 'credit_limit'];

    yield 'Line of Credit' => [LiabilityType::lineOfCredit(), 'credit_limit'];

    yield 'Overdraft' => [LiabilityType::overdraft(), 'credit_limit'];

    yield 'Store Card' => [LiabilityType::storeCard(), 'credit_limit'];

    yield 'Bridging Finance' => [LiabilityType::bridgingFinance(), 'amount_financed'];

    yield 'Hire Purchase' => [LiabilityType::hirePurchase(), 'amount_financed'];

    yield 'Lease' => [LiabilityType::lease(), 'amount_financed'];

    yield 'Personal Loan' => [LiabilityType::personalLoan(), 'amount_financed'];

    yield 'Buy Now Pay Later' => [LiabilityType::buyNowPayLater(), 'credit_limit'];
});
