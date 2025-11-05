<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\OtherName;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it("maps a person's other name", function () {
    $person = Person::factory()->create([
        'other_first_name' => 'foo',
        'other_middle_name' => 'bar',
        'other_last_name' => 'baz',
    ]);

    expect(OtherName::fromPerson($person)->toArray())
        ->firstName->toBe('foo')
        ->middleName->toBe('bar')
        ->lastName->toBe('baz');
});

it("maps a person's other name with nulls", function () {
    $person = Person::factory()->create([
        'other_first_name' => null,
        'other_middle_name' => null,
        'other_last_name' => null,
    ]);

    expect(OtherName::fromPerson($person)->toArray())
        ->firstName->toBeNull()
        ->middleName->toBeNull()
        ->lastName->toBeNull();
});
