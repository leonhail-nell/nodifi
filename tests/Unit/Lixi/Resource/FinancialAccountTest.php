<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use Illuminate\Testing\Assert;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('maps the financial institution name', function (string $financialInstitution, ?string $financialInstitutionOther, ?string $expected) {
    expect((new FinancialAccount([
        '@FinancialInstitution' => $financialInstitution,
        '@OtherFIName' => $financialInstitutionOther,
    ]))->financialInstitutionName())->toBe($expected);
})->with('accountNumberProvider');

it('handles no financial institution set', function () {
    expect((new FinancialAccount())->financialInstitutionName())->toBeNull();
});

it('handles other financial institution', function () {
    expect((new FinancialAccount([
        '@FinancialInstitution' => 'Other',
        '@OtherFIName' => "Davey Jones' Locker",
    ]))->financialInstitutionName())->toBe('Other');
});

it('handles other financial institution not set', function () {
    expect((new FinancialAccount([
        '@FinancialInstitution' => 'Other',
        '@OtherFIName' => '',
    ]))->financialInstitutionName())->toBe('Other');
});

it('handles transformed lixi financial institution', function () {
    expect((new FinancialAccount([
        '@FinancialInstitution' => 'Suncorp',
        '@OtherFIName' => 'Suncorp',
    ]))->financialInstitutionName())->toBe('Suncorp Metway');
});

it('handles non-nodifi enum financial institution', function () {
    expect((new FinancialAccount([
        '@FinancialInstitution' => 'Zagga',
        '@OtherFIName' => 'Zagga',
    ]))->financialInstitutionName())->toBe('Other');
});

it('sets other financial instution correctly', function (
    ?string $lixiFin,
    ?string $otherFin,
    ?string $expected,
) {
    expect((new FinancialAccount([
        '@FinancialInstitution' => $lixiFin,
        '@OtherFIName' => $otherFin,
    ]))->otherFinancialInstitutionName())->toBe($expected);
})->with([
    'Same Nodifi and Lixi value' => [
        'Pepper',
        'Pepper',
        'Pepper',
    ],
    'Different Financial Ins to Other Ins' => [
        'Zagga',
        'This is other fin',
        'This is other fin (Zagga)',
    ],
    'Has Nodifi Enum' => [
        'Suncorp',
        'Suncorp',
        'Suncorp',
    ],
    'Other value' => [
        'Other',
        'Suncorp',
        'Suncorp',
    ],
    'Non-Nodifi Enum' => [
        'Other',
        'Zagga',
        'Zagga',
    ],
    'Empty values' => [
        null,
        '',
        null,
    ],
]);

it('sets bank account details when set', function () {
    Assert::assertArraySubset([
        'bank_account_name' => 'Testing',
        'bank_account_number' => '123987',
        'bsb_number' => '654123',
    ], (new FinancialAccount([
        '@AccountName' => 'Testing',
        '@AccountNumber' => '123987',
        '@BSB' => '654123',
    ]))->toNodifi());
});

it('handles bank account not set', function () {
    Assert::assertArraySubset([
        'bank_account_name' => '',
        'bank_account_number' => '',
        'bsb_number' => '',
    ], (new FinancialAccount([
        '@AccountName' => null,
        '@AccountNumber' => null,
        '@BSB' => null,
    ]))->toNodifi());
});

it('handles long bank account numbers', function () {
    Assert::assertArraySubset([
        'bank_account_name' => 'This is a really long name that wont fit.',
        'bank_account_number' => 'This is a really l',
        'bsb_number' => 'This is a really l',
    ], (new FinancialAccount([
        '@AccountName' => 'This is a really long name that wont fit.',
        '@AccountNumber' => 'This is a really long name that wont fit.',
        '@BSB' => 'This is a really long name that wont fit.',
    ]))->toNodifi());
});

dataset('accountNumberProvider', function () {
    yield 'ANZ' => ['ANZ Bank', null, 'ANZ'];

    yield 'Cash flow it' => ['Other', 'Cash flow it', 'Other'];

    yield 'Commonwealth Bank' => ['Commonwealth Bank', null, 'CBA'];

    yield 'Latitude' => ['Other', 'Latitude', 'Other'];

    yield 'Macquarie' => ['Macquarie', null, 'Macquarie'];

    yield 'Money Place' => ['Other', 'Money Place', 'Other'];

    yield 'Moula' => ['Other', 'Moula', 'Other'];

    yield 'NAB' => ['NAB', null, 'NAB'];

    yield 'Now Finance' => ['Other', 'Now Finance', 'Other'];

    yield 'Pepper' => ['Pepper', null, 'Pepper'];

    yield 'Plenti' => ['Other', 'Plenti', 'Other'];

    yield 'Prospa' => ['Other', 'Prospa', 'Other'];

    yield 'Shift' => ['Other', 'Shift', 'Other'];

    yield 'Spotcap' => ['Other', 'Spotcap', 'Other'];

    yield 'Westpac Bank' => ['Westpac Bank', null, 'Westpac'];

    yield 'Wisr' => ['Other', 'Wisr', 'Other'];
});
