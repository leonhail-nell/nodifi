<?php

namespace Tests\Unit\FAM;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group FAM
 */
class PrimaryApplicantTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_primary_applicant_of_a_consumer_application()
    {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)->create();

        /** @var \App\Models\Application\Kind $kind */
        $kind = Resources::getModel('kinds')->firstWhere([
            'resource' => 'parts',
            'name' => 'Applicant',
        ]);

        /** @var \Illuminate\Database\Eloquent\Collection $people */
        $people = factory(Person::class)->times(3)->create();

        /** @var \App\Models\Application\Person $person */
        $primaryApplicant = $people->first();

        foreach ($people as $priority => $person) {
            /** @var \App\Models\Application\Part $part */
            $part = $person->parentParts()->save(FactoryHelpers::makePart('parent', 'businesses', [
                'priority' => ++$priority,
            ]));

            $part->application()->associate($application);
            $part->kind()->associate($kind);
            $part->save();

            $application->people()->save($person);
        }

        $this->assertTrue($application->refresh()->primaryApplicant()->is($primaryApplicant));
    }
}
