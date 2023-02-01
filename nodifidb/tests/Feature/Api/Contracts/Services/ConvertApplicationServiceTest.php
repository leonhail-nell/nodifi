<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\LoanType;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class ConvertApplicationServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_convert_an_application()
    {
        $application = factory(Application::class)->state('commercial-entity')->create();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part2 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part2->parent()->associate($application->loan);
        $part2->child()->associate($person1);
        $part2->save();

        $child1 = $application->parts()->whereIn('priority', [0, null])->skip(0)->first();

        $data = [
            'application-type' => 'Consumer - Individual',
            'loan-type' => LoanType::unsecured(),
            'application-id' => $application->id,
            'applicant-1-id' => $child1->child_partable_id,
        ];

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/services/convert-application.json');
    }
}
