<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\MobilePhoneType;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps mobile phone', function () {
    $dto = MobilePhoneType::fromPhone('0498765432');

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->countryCode)->toBe('61');
    expect($dto->phoneNumber)->toBe('498765432');

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises mobile phone', function () {
    $dto = MobilePhoneType::fromPhone('0498765432');

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['CountryCode'])->toBe('61');
        expect($dto['PhoneNumber'])->toBe('498765432');
    });
});
