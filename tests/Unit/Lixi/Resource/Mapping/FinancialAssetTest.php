<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\FinancialInstitution as NodifiFinancialInstitution;
use App\Nodifi\Lixi\Enum\FinancialInstitution;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;
use Illuminate\Support\Arr;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps a financial asset', function () {
    $asset = new FinancialAsset($this->fixture('financial-asset'));

    expect($asset->toNodifi())->toBe([
        'financial_institution' => 'Other',
        'other_institution' => 'Commonwealth Bank of Australia',
        'bank_account_name' => 'Savings',
        'bank_account_number' => '987654321',
        'bsb_number' => '123456',
    ]);
});

it('correctly maps a financial asset with known institution', function (
    string $lixiFin,
    string $expected,
) {
    $fixture = with($this->fixture('financial-asset'), function ($fixture) use ($lixiFin) {
        Arr::set($fixture, 'AccountNumber.@FinancialInstitution', $lixiFin);
        Arr::set($fixture, 'AccountNumber.@OtherFIName', '');

        return $fixture;
    });

    expect((new FinancialAsset($fixture))->toNodifi())->toBe([
        'financial_institution' => $expected,
        'other_institution' => null,
        'bank_account_name' => 'Savings',
        'bank_account_number' => '987654321',
        'bsb_number' => '123456',
    ]);
})->with([
    'Westpac Institution' => [
        'Westpac Bank',
        'Westpac',
    ],
    'Suncorp' => [
        'Suncorp',
        'Suncorp Metway',
    ],
]);

it('maps long bank account numbers', function () {
    $asset = new FinancialAsset(array_merge($this->fixture('financial-asset'), [
        'AccountNumber' => [
            '@AccountName' => 'This is a really long name that wont fit.',
            '@AccountNumber' => 'This is a really long name that wont fit.',
            '@BSB' => 'This is a really long name that wont fit.',
        ],
    ]));

    expect($asset->toNodifi())->toMatchArray([
        'bank_account_name' => 'This is a really long name that wont fit.',
        'bank_account_number' => 'This is a really l',
        'bsb_number' => 'This is a really l',
    ]);
});

it('correctly maps the financial and other institution', function (
    ?FinancialInstitution $lixiFin,
    ?string $lixiOtherFin,
    ?NodifiFinancialInstitution $expectedFin,
    ?string $expectedOtherFin,
) {
    $fixture = with($this->fixture('financial-asset'), function ($fixture) use ($lixiFin, $lixiOtherFin) {
        Arr::set($fixture, 'AccountNumber.@FinancialInstitution', $lixiFin);
        Arr::set($fixture, 'AccountNumber.@OtherFIName', $lixiOtherFin);

        return $fixture;
    });

    expect((new FinancialAsset($fixture))->toNodifi())
        ->financial_institution->toBe($expectedFin?->value)
        ->other_institution->toBe($expectedOtherFin);
})->with([
    'Has Nodifi Enum' => [
        FinancialInstitution::suncorp(),
        'Suncorp',
        fn () => NodifiFinancialInstitution::suncorpMetway(),
        'Suncorp',
    ],
    'Non-Nodifi Enum' => [
        FinancialInstitution::zagga(),
        'Zagga',
        fn () => NodifiFinancialInstitution::other(),
        'Zagga',
    ],
    'Financial Institution is different from Other Institution' => [
        FinancialInstitution::zagga(),
        'This is other inst',
        fn () => NodifiFinancialInstitution::other(),
        'This is other inst (Zagga)',
    ],
    'Financial Institution is Other' => [
        FinancialInstitution::other(),
        'Zagga',
        fn () => NodifiFinancialInstitution::other(),
        'Zagga',
    ],
    'Null Financial Institution' => [
        null,
        '',
        null,
        null,
    ],
]);
