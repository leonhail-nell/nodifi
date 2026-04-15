<?php

namespace Tests\Unit\FAM;

use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Models\Application\Part;
use App\Models\Application\Person;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('FAM')]
class PrimaryApplicantTest extends TenantedTestCase
{
    #[Test]
    public function it_identifies_the_primary_applicant_of_a_consumer_application(): void
    {
        /** @var Application $application */
        $application = Application::factory()->create();

        $kind = Kind::firstWhere([
            'resource' => 'parts',
            'name' => 'Applicant',
        ]);

        /** @var Collection $people */
        $people = Person::factory()->count(3)->create();

        /** @var Person $person */
        $primaryApplicant = $people->first();

        foreach ($people as $priority => $person) {
            /** @var Part $part */
            $part = Part::factory()->make([
                'priority' => ++$priority,
            ]);

            $person->parentParts()->save($part);

            $part->application()->associate($application);
            $part->kind()->associate($kind);
            $part->save();

            $application->people()->save($person);
        }

        $this->assertTrue($application->refresh()->primaryApplicant()->is($primaryApplicant));
    }
}
