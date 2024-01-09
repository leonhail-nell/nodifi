<?php

declare(strict_types=1);

use App\Data\Applications\PersonData;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates and returns the correct person data', function () {
    $person = Person::factory()->consumerIndividual()->applicant()->create([
        'gender' => 'Lizard',
        'marital_status' => null,
        'medicare_position_on_card' => null,
        'comprehensive_credit_score' => null,
        'medicare_colour_of_card' => null,
    ]);

    $personData = PersonData::from($person);

    $this->assertInstanceOf(PersonData::class, $personData);
});

it('creates person data with incomplete identification', function () {
    $person = Person::factory()->consumerIndividual()->withoutIdentification()->create([]);
    $personData = PersonData::from($person);

    $this->assertInstanceOf(PersonData::class, $personData);
});
