<?php

namespace Tests\Unit\Lenders\Pepper;

use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableApplicationsTestSeeder;
use Illuminate\Support\Carbon;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Pepper
 */
abstract class ApplicationSubmissionTest extends TenantedTestCase
{
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2022-11-01');

        $this->seed(SubmittableApplicationsTestSeeder::class);

        $this->application = Application::firstWhere('guid', SubmittableApplicationsTestSeeder::APPLICATION_SECURED_PEPPER);
    }
}
