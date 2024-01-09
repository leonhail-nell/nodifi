<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\FeesType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps fee type', function (Enum\FeesType $type, string $method) {
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\FeesType */
    $dto = FeesType::$method(100);

    expect($dto->feesType)->toBe($type);
    expect($dto->amount)->toEqual(Money::make(100));

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
})->with('feeTypeProvider');

it('handles a null fee value', function () {
    expect(FeesType::ofType(Enum\FeesType::EstablishmentFee, null)->amount)->toEqual(Money::make(0));
});

dataset('feeTypeProvider', function () {
    return [
        'Establishment fee' => [Enum\FeesType::EstablishmentFee, 'establishmentFee'],
    ];
});
