<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\Unarchive;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class UnarchiveTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_unarchives_an_application(): void
    {
        $application = Application::factory()->draft()->archived()->create();

        Unarchive::make()->__invoke($application);

        $this->assertNull($application->refresh()->archived_at);
    }

    /**
     * @test
     */
    public function it_doesnt_unarchive_a_scenario(): void
    {
        $this->expectException(ApplicationException::class);
        $this->expectExceptionCode(3);

        $application = Application::factory()->scenario()->create();

        Unarchive::make()->__invoke($application);
    }

    /**
     * @test
     */
    public function it_doesnt_unarchive_an_already_archived_application(): void
    {
        $this->expectException(ApplicationException::class);
        $this->expectExceptionCode(4);

        $application = Application::factory()->create();

        Unarchive::make()->__invoke($application);
    }
}
