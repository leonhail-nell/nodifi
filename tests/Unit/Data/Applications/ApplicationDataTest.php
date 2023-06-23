<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\ApplicationData;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use Tests\TenantedTestCase;

class ApplicationDataTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_creates_data_with_no_active_submissions()
    {
        $application = Application::factory()
            ->create();

        $application->lenderSubmissions()
            ->save(LenderSubmission::factory()->create());

        $application->assisterSubmissions()
            ->save(LenderSubmission::factory()->create());

        $data = ApplicationData::from($application);

        $this->assertInstanceOf(ApplicationData::class, $data);
    }
}
