<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Models\Application\Person;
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
}
