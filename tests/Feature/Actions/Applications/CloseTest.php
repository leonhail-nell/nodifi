<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\Close;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class CloseTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_closes_a_won_application(): void
    {
        $application = Application::factory()->create();

        $this->app->get(Close::class)->__invoke(
            $application,
            true
        );

        $application->refresh();
        $this->assertEquals(ApplicationStatus::closedWon(), $application->status);
        $this->assertEquals(ApplicationStage::won(), $application->stage);
    }

    /**
     * @test
     */
    public function it_closes_a_lost_application(): void
    {
        $application = Application::factory()->create();

        $this->app->get(Close::class)->__invoke(
            $application,
            false
        );

        $application->refresh();
        $this->assertEquals(ApplicationStatus::closedLost(), $application->status);
        $this->assertEquals(ApplicationStage::closedLost(), $application->stage);
    }
}
