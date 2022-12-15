<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Person;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class PersonTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_primary_applicant()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $kind = Resources::getModel('kinds')->find('3-2');

        $primary = tap($application->people()->create(['first_name' => 'John']), function (Person $person) use ($kind) {
            /** @var \App\Models\Application\Part $part */
            $part = $person->parentParts()->create(['priority' => 1]);
            $part->kind()->associate($kind)->save();
        });

        tap($application->people()->create(['last_name' => 'Jane']), function (Person $person) use ($kind) {
            /** @var \App\Models\Application\Part $part */
            $part = $person->parentParts()->create(['priority' => 2]);
            $part->kind()->associate($kind)->save();
        });

        tap($application->people()->primaryApplicant()->first(), function (Person $person) use ($primary) {
            $this->assertTrue($primary->is($person));
            $this->assertTrue($person->isPrimaryApplicant());
        });
    }

    /** @test */
    public function it_identifies_the_current_occupancy()
    {
        /** @var \App\Models\Application\Person */
        $person = FactoryHelpers::factory('people')->create();

        /** @var \App\Models\Application\Occupancy */
        $occupancy = FactoryHelpers::factory('occupancies')->state('current')->create();

        $person->occupancies()->save($occupancy);

        $this->assertTrue($person->current_occupancy->is($occupancy));
    }

    /** @test */
    public function it_identifies_the_previous_occupancy()
    {
        /** @var \App\Models\Application\Person */
        $person = FactoryHelpers::factory('people')->create();

        FactoryHelpers::factory('occupancies')->state('current')->create();

        /** @var \App\Models\Application\Occupancy */
        $occupancy = FactoryHelpers::factory('occupancies')->state('previous')->create();

        $person->occupancies()->save($occupancy);

        $this->assertTrue($person->previous_occupancy->is($occupancy));
    }

    /** @test */
    public function it_identifies_the_correct_previous_occupancy()
    {
        /** @var \App\Models\Application\Person */
        $person = FactoryHelpers::factory('people')->create();

        FactoryHelpers::factory('occupancies')->state('current')->create();

        /** @var \App\Models\Application\Occupancy */
        $occupancy = FactoryHelpers::factory('occupancies')->state('previous')->create([
            'start_date' => '2021-10-28',
            'end_date' => '2022-11-28',
        ]);

        /** @var \App\Models\Application\Occupancy */
        $other = FactoryHelpers::factory('occupancies')->state('previous')->create([
            'start_date' => '2018-10-28',
            'end_date' => '2021-10-27',
        ]);

        $person->occupancies()->save($occupancy);
        $person->occupancies()->save($other);

        $this->assertTrue($person->previous_occupancy->is($occupancy));
    }
}
