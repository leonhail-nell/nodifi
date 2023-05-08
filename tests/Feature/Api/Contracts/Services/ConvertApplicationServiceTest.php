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
    public function it_can_convert_an_application(): void
    {
        $application = Application::factory()->commercialEntity()->create();

        /** @var \App\Models\Application\Person $person */
        $person = $application->people()->save(
            Person::factory()->make()
        );

        $part = $application->parts()->save(
            Part::factory()->director()->make()
        );

        $part->parent()->associate($application->loan);
        $part->child()->associate($person);
        $part->save();

        $child = $application->parts()->whereIn('priority', [0, null])->skip(0)->first();

        $data = [
            'application-type' => 'Consumer - Individual',
            'loan-type' => LoanType::unsecured(),
            'application-id' => $application->id,
            'applicant-1-id' => $child->child_partable_id,
        ];

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/services/convert-application.json');
    }

    /** @test */
    public function it_resets_personal_loan_reason_for_applications_converted_to_secured()
    {
        $application = Application::factory()->consumerIndividual()->create();

        $application->loan->update(['loan_type' => 'Unsecured']);

        /** @var \App\Models\Application\Person $person */
        $person = $application->people()->save(
            Person::factory()->make()
        );

        $part = $application->parts()->save(
            Part::factory()->director()->make()
        );

        $part->parent()->associate($application->loan);
        $part->child()->associate($person);
        $part->save();

        $child = $application->parts()->whereIn('priority', [0, null])->skip(0)->first();

        $data = [
            'application-type' => 'Consumer - Individual',
            'loan-type' => LoanType::assetFinance(),
            'application-id' => $application->id,
            'applicant-1-id' => $child->child_partable_id,
        ];

        $this
            ->postJson(route('run-service', 'convert'), [
                'data' => $data,
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/services/convert-application.json');

        $this->assertNull($application->refresh()->loan->personal_loan_reason);
    }
}
