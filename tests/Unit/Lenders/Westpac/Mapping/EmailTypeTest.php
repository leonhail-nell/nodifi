<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\EmailType;
use App\Models\Application\Person;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps email', function () {
    $dto = EmailType::fromPerson(Person::factory()->make([
        'email' => 'john.doe@nodifi.test',
    ]));

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->emailAddress)->toBe('john.doe@nodifi.test');

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises email', function () {
    $dto = EmailType::fromPerson(Person::factory()->make([
        'email' => 'john.doe@nodifi.test',
    ]));

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['EmailAddress'])->toBe('john.doe@nodifi.test');
    });
});
