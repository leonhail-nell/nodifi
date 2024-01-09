<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\DriversLicenceType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps drivers licence', function () {
    $dto = DriversLicenceType::fromPerson(Person::factory()->make([
        'drivers_licence_number' => '012345678',
        'drivers_licence_state' => (string) State::southAustralia(),
        'drivers_licence_expiry' => Date::parse('2033-12-31'),
    ]));

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->driversLicenceNumber)->toBe('012345678');
    expect($dto->state)->toBe(Enum\State::SA);
    expect(Date::parse('2033-12-31')->equalTo($dto->expiryDate))->toBeTrue();

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises drivers licence', function () {
    $dto = DriversLicenceType::fromPerson(Person::factory()->make([
        'drivers_licence_number' => '012345678',
        'drivers_licence_state' => (string) State::southAustralia(),
        'drivers_licence_expiry' => Date::parse('2033-12-31'),
    ]));

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['DriversLicenceNumber'])->toBe('012345678');
        expect($dto['State'])->toBe('SA');
        expect($dto['ExpiryDate'])->toBe('31/12/2033');
    });
});
