<?php

declare(strict_types=1);

use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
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
