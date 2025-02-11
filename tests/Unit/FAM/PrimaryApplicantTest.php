<?php

namespace Tests\Unit\FAM;

use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Models\Application\Person;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

#[Group('FAM')]
class PrimaryApplicantTest extends TenantedTestCase
{
    #[Test]
    public function it_identifies_the_primary_applicant_of_a_consumer_application(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $kind = Kind::firstWhere([
            'resource' => 'parts',
            'name' => 'Applicant',
        ]);

        /** @var \Illuminate\Database\Eloquent\Collection $people */
        $people = Person::factory()->count(3)->create();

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
