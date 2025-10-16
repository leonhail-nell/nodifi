<?php

declare(strict_types=1);

use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies credit card', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Liability::make(['kind_id' => $kind()])->isCreditCard());
})->with('creditCardProvider');

it('identifies unsecured personal loan', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Liability::make(['kind_id' => $kind()])->isUnsecuredPersonalLoan());
})->with('personalLoanProvider');

it('identifies if its to be paid out', function (): void {
    $this->assertTrue(Liability::make(['to_be_paid_out' => 'Yes'])->isToBePaidOut());
    $this->assertFalse(Liability::make(['to_be_paid_out' => 'No'])->isToBePaidOut());
});

it('identifies financial institution correctly', function (
    ?string $financialInst,
    ?string $otherInst,
    string $expected,
): void {
    $this->assertSame($expected, Liability::factory()->make([
        'financial_institution' => $financialInst,
        'other_institution' => $otherInst,
    ])->financial_institution_name);
})->with('financialInstitutionProvider');

it('identifies property liabilities', function (callable $kind) {
    $this->assertTrue(
        Liability::make(['kind_id' => $kind()])->isProperty()
    );
})->with('propertyProvider');

it('identifies loan real estate', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Liability::make(['kind_id' => $kind()])->isRealEstate());
})->with('realEstateProvider');

it('shows the relevant amount borrowed depending on the liability type', function (callable $liability): void {
    expect($liability())
        ->amount_borrowed->toEqual(Money::make(1000));
})->with([
    'Credit Card' => [fn () => Liability::make(['kind_id' => Kinds\Liability::creditCard(), 'amount_financed' => 500, 'credit_limit' => 1000])],
    'Fuel Card' => [fn () => Liability::make(['kind_id' => Kinds\Liability::fuelCard(), 'amount_financed' => 500, 'credit_limit' => 1000])],
    'Overdraft' => [fn () => Liability::make(['kind_id' => Kinds\Liability::overdraft(),  'amount_financed' => 5000, 'credit_limit' => 1000])],
    'Store card' => [fn () => Liability::make(['kind_id' => Kinds\Liability::storeCard(), 'amount_financed' => 500, 'credit_limit' => 1000])],
    'Line of credit' => [fn () => Liability::make(['kind_id' => Kinds\Liability::lineOfCreditUnsecured(), 'amount_financed' => 500, 'credit_limit' => 1000])],
    'BNPL' => [fn () => Liability::make(['kind_id' => Kinds\Liability::buyNowPayLater(), 'amount_financed' => 500, 'credit_limit' => 1000])],
    'Null' => [fn () => Liability::make(['kind_id' => null,  'amount_financed' => 1000, 'credit_limit' => 500])],
]);

it('provides a description for liability', function (callable $liability, string $description): void {
    expect($liability())->description->toBe($description);
})->with([
    'Just Kind set' => [fn () => Liability::make(['kind_id' => Kinds\Liability::HECSHELP()]), 'HECS-HELP'],
    'Existing Description' => [fn () => Liability::make(['kind_id' => Kinds\Liability::HECSHELP(), 'liability_description' => 'Existing Description']), 'Existing Description'],
    'With financial institution' => [fn () => Liability::make(['kind_id' => Kinds\Liability::storeCard(), 'financial_institution' => FinancialInstitution::CBA()->value]), 'Store Card (CBA)'],
    'With other financial institution' => [fn () => Liability::make(['kind_id' => Kinds\Liability::lineOfCreditUnsecured(), 'financial_institution' => FinancialInstitution::other()->value, 'other_institution' => 'Bank of Jeff']), 'Line of Credit - Unsecured (Bank of Jeff)'],
    'Null' => [fn () => Liability::make(['kind_id' => null]), 'Liability'],
]);

dataset('creditCardProvider', function () {
    return [
        'Credit Card' => [fn () => Kinds\Liability::creditCard(), true],
        'Fuel Card' => [fn () => Kinds\Liability::fuelCard(), true],
        'Line of credit' => [fn () => Kinds\Liability::lineOfCreditUnsecured(), true],
        'Overdraft' => [fn () => Kinds\Liability::overdraft(), true],
        'Store card' => [fn () => Kinds\Liability::storeCard(), true],
        'Null' => [fn () => null, false],
    ];
});

dataset('personalLoanProvider', function () {
    return [
        'Unsecured Personal Loan' => [fn () => Kinds\Liability::unsecuredPersonalLoan(), true],
        'Other Loan' => [fn () => Kinds\Liability::otherLoan(), false],
        'Null' => [fn () => null, false],
    ];
});

dataset('financialInstitutionProvider', function () {
    return [
        'Financial Institution is not Other' => [
            'AMP',
            null,
            'AMP',
        ],
        'Financial Institution is Other' => [
            'Other',
            'AMP',
            'AMP',
        ],
        'Financial Institution is Other and not an Enum Value' => [
            'Other',
            'Some Obscure Institution',
            'Some Obscure Institution',
        ],
        'Financial Institution is not Other with a Non-empty Other Field' => [
            'ANZ',
            'Some Obscure Institution',
            'ANZ',
        ],
        'Both are empty' => [
            null,
            null,
            '',
        ],
    ];
});

it('identifies if liability is secured', function (callable $liability, bool $expected): void {
    expect($liability()->isSecured())->toBe($expected);
})->with([
    'Credit Card' => [fn () => Liability::make(['kind_id' => Kinds\Liability::creditCard()]), false],
    'Fuel Card' => [fn () => Liability::make(['kind_id' => Kinds\Liability::fuelCard()]), false],
    'Line of credit' => [fn () => Liability::make(['kind_id' => Kinds\Liability::lineOfCreditUnsecured()]), false],
    'Overdraft' => [fn () => Liability::make(['kind_id' => Kinds\Liability::overdraft()]), false],
    'Store card' => [fn () => Liability::make(['kind_id' => Kinds\Liability::storeCard()]), false],
    'Mortgage Investment' => [fn () => Liability::make(['kind_id' => Kinds\Liability::mortgageInvestment()]), true],
    'Mortgage Owner Occupied' => [fn () => Liability::make(['kind_id' => Kinds\Liability::mortgageOwnerOccupied()]), true],
    'Line of Credit - Secured' => [fn () => Liability::make(['kind_id' => Kinds\Liability::lineOfCreditSecured()]), true],
    'Novated Lease' => [fn () => Liability::make(['kind_id' => Kinds\Liability::novatedLease()]), true],
    'Car Loan' => [fn () => Liability::make(['kind_id' => Kinds\Liability::carLoan()]), true],
    'Other Asset Loan' => [fn () => Liability::make(['kind_id' => Kinds\Liability::otherAssetLoan()]), true],
    'Unsecured Personal Loan' => [fn () => Liability::make(['kind_id' => Kinds\Liability::unsecuredPersonalLoan()]), false],
    'Other Loan' => [fn () => Liability::make(['kind_id' => Kinds\Liability::otherLoan()]), false],
    'No Kind' => [fn () => Liability::make(['kind_id' => null]), false],
]);

dataset('propertyProvider', function () {
    return [
        'Owner occupied' => [fn () => Kinds\Liability::mortgageOwnerOccupied()],
        'Investment property' => [fn () => Kinds\Liability::mortgageInvestment()],
    ];
});

dataset('realEstateProvider', function () {
    return [
        'Line of Credit - Secured' => [fn () => Kinds\Liability::lineOfCreditSecured(), true],
        'Mortgage Investment' => [fn () => Kinds\Liability::mortgageInvestment(), true],
        'Mortgage Owner Occupied' => [fn () => Kinds\Liability::mortgageOwnerOccupied(), true],
        'Null' => [fn () => null, false],
    ];
});
