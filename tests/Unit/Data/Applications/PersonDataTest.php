<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\PersonData;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

class PersonDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_person_data()
    {
        $person = Person::factory()->consumerIndividual()->applicant()->create([
            'gender' => 'Lizard',
            'marital_status' => null,
            'medicare_position_on_card' => null,
            'comprehensive_credit_score' => null,
            'medicare_colour_of_card' => null,
        ]);

        $personData = PersonData::from($person);

        $this->assertInstanceOf(PersonData::class, $personData);
    }

    /** @test */
    public function it_creates_person_data_with_incomplete_identification()
    {
        $person = Person::factory()->consumerIndividual()->withoutIdentification()->create([]);
        $personData = PersonData::from($person);

        $this->assertInstanceOf(PersonData::class, $personData);
    }
}
