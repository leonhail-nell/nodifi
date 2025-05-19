<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\DependentsType;
use App\Models\Application\Person;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps dependents', function () {
    $dto = DependentsType::fromPerson(Person::factory()->make([
        'number_of_dependants' => 2,
        'age_of_dependants' => '2,4',
    ]));

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->numberOfDependents)->toEqual(2);
    expect($dto->dependentList->dependent)->toHaveCount(2);
    expect($dto->dependentList->dependent[0]->age)->toBe(2);
    expect($dto->dependentList->dependent[1]->age)->toBe(4);

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises dependents', function (
    string $ageOfDepedants,
) {
    $dto = DependentsType::fromPerson(Person::factory()->make([
        'number_of_dependants' => 2,
        'age_of_dependants' => $ageOfDepedants,
    ]));

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['NumberOfDependents'])->toBe(2);
        expect($dto['DependentList']['Dependent'])->toHaveCount(2);
        expect($dto['DependentList']['Dependent'][0]['Age'])->toBe(2);
        expect($dto['DependentList']['Dependent'][1]['Age'])->toBe(4);
    });
})->with([
    ['2,4'],
    [',2,,4'],
]);

it('correctly maps dependents when there are none', function () {
    $dto = DependentsType::fromPerson(Person::factory()->make([
        'number_of_dependants' => null,
        'age_of_dependants' => null,
    ]));

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->numberOfDependents)->toEqual(0);
    expect($dto->dependentList)->toBeNull();

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises dependents where there are none', function () {
    $dto = DependentsType::fromPerson(Person::factory()->make([
        'number_of_dependants' => null,
        'age_of_dependants' => null,
    ]));

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['NumberOfDependents'])->toBe(0);
        $this->assertArrayNotHasKey('DependentList', $dto);
    });
});

it('correctly maps dependants when age is comma string', function () {
    $dto = DependentsType::fromPerson(Person::factory()->make([
        'number_of_dependants' => 2,
        'age_of_dependants' => ',',
    ]));

    expect($dto->numberOfDependents)->toEqual(0);
    expect($dto->dependentList)->toBeNull();
});
