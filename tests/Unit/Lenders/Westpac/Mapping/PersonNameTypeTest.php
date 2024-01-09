<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\PersonNameType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Gender;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps person name', function () {
    $dto = PersonNameType::fromPerson(tap(Person::factory()->make([
        'first_name' => 'LeBron',
        'other_first_name' => null,
        'middle_name' => 'Raymone',
        'other_middle_name' => null,
        'last_name' => 'James',
        'other_last_name' => null,
        'gender' => (string) Gender::male(),
    ]), fn (Person $person) => $person->setRelation('application', Application::make(['guid' => 'testing']))));

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->title)->toBe(Enum\PersonName\Title::Mr);
    expect($dto->firstName)->toBe('LeBron');
    expect($dto->middleName)->toBe('Raymone');
    expect($dto->surname)->toBe('James');
    expect($dto->otherTitle)->toBeNull();
    expect($dto->otherName)->toBe('NIL');

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises person name', function () {
    $dto = PersonNameType::fromPerson(tap(Person::factory()->make([
        'first_name' => 'LeBron',
        'other_first_name' => null,
        'middle_name' => 'Raymone',
        'other_middle_name' => null,
        'last_name' => 'James',
        'other_last_name' => null,
        'gender' => (string) Gender::male(),
    ]), fn (Person $person) => $person->setRelation('application', Application::make(['guid' => 'testing']))));

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['FirstName'])->toBe('LeBron');
        expect($dto['MiddleName'])->toBe('Raymone');
        expect($dto['Surname'])->toBe('James');
        expect($dto['Title'])->toBe('Mr');
        expect($dto['OtherName'])->toBe('NIL');
    });
});

it('correctly maps person name with other name', function () {
    $dto = PersonNameType::fromPerson(Person::factory()->make([
        'first_name' => 'Kobe',
        'other_first_name' => 'The',
        'middle_name' => 'Bean',
        'other_middle_name' => 'Black',
        'last_name' => 'Bryant',
        'other_last_name' => 'Mamba',
        'gender' => (string) Gender::male(),
    ]));

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->title)->toBe(Enum\PersonName\Title::Mr);
    expect($dto->firstName)->toBe('Kobe');
    expect($dto->middleName)->toBe('Bean');
    expect($dto->surname)->toBe('Bryant');
    expect($dto->otherTitle)->toBeNull();
    expect($dto->otherName)->toBe('The Black Mamba');

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises person name with other name', function () {
    $dto = PersonNameType::fromPerson(Person::factory()->make([
        'id' => 24,
        'first_name' => 'Kobe',
        'other_first_name' => 'The',
        'middle_name' => 'Bean',
        'other_middle_name' => 'Black',
        'last_name' => 'Bryant',
        'other_last_name' => 'Mamba',
        'gender' => (string) Gender::male(),
    ]));

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['FirstName'])->toBe('Kobe');
        expect($dto['MiddleName'])->toBe('Bean');
        expect($dto['Surname'])->toBe('Bryant');
        expect($dto['OtherName'])->toBe('The Black Mamba');
        expect($dto['Title'])->toBe('Mr');
    });
});

it('strips extraneous space from other name', function () {
    $dto = PersonNameType::fromPerson(Person::factory()->make([
        'other_first_name' => 'Black',
        'other_middle_name' => null,
        'other_last_name' => 'Mamba',
    ]));

    expect($dto->otherName)->toBe('Black Mamba');
});
