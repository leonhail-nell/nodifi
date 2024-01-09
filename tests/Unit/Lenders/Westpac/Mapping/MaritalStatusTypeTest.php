<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\MaritalStatusType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\MaritalStatus;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps marital status', function () {
    $dto = MaritalStatusType::fromPerson(Person::factory()->make([
        'marital_status' => (string) MaritalStatus::married(),
    ]));

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->maritalStatusName)->toEqual(Enum\MaritalStatus\MaritalStatusName::Married);

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises marital status', function () {
    $dto = MaritalStatusType::fromPerson(Person::factory()->make([
        'marital_status' => (string) MaritalStatus::married(),
    ]));

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['MaritalStatusName'])->toBe('Married');
    });
});
