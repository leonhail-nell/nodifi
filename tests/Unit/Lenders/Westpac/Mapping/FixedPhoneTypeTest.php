<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\FixedPhoneType;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps phone number', function () {
    $dto = FixedPhoneType::fromPhone('0880000001');

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->countryCode)->toBe('61');
    expect($dto->areaCode)->toBe('08');
    expect($dto->phoneNumber)->toBe('80000001');

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises phone number', function () {
    $dto = FixedPhoneType::fromPhone('0880000001');

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['CountryCode'])->toBe('61');
        expect($dto['AreaCode'])->toBe('08');
        expect($dto['PhoneNumber'])->toBe('80000001');
    });
});
