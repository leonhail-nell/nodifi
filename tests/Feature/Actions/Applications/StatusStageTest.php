<?php

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\StatusStage;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class StatusStageTest extends TenantedTestCase
{
    /** @test */
    public function it_updates_a_status_and_stage()
    {
        $application = Application::factory()->consumerIndividual()->create();

        StatusStage::make()->__invoke($application, ApplicationStatus::closedWon(), ApplicationStage::closedWon());

        $application->refresh();

        $this->assertEquals(ApplicationStatus::closedWon(), $application->status);
        $this->assertEquals(ApplicationStage::closedWon(), $application->stage);

    }

    /** @test */
    public function it_updates_a_status_and_stage_controller()
    {
        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()->consumerIndividual()->create();

        $this->post(route('inertia.applications.statusstage', $application), [
            'status' => ApplicationStatus::closedWon(),
            'stage' => ApplicationStage::closedWon(),
        ])->assertRedirect();

        $application->refresh();

        $this->assertEquals(ApplicationStatus::closedWon(), $application->status);
        $this->assertEquals(ApplicationStage::closedWon(), $application->stage);
    }

    /** @test */
    public function it_fails_validation_if_status_or_stage_not_present()
    {
        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()->consumerIndividual()->create();

        $this->post(route('inertia.applications.statusstage', $application), [
        ])->assertSessionHasErrors(['status', 'stage']);

    }
}
