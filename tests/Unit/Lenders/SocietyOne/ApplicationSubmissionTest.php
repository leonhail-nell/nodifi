<?php

namespace Tests\Unit\Lenders\SocietyOne;

use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Carbon;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-SocietyOne
 */
abstract class ApplicationSubmissionTest extends TenantedTestCase
{
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2023-08-03');

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        $this->application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
    }
}
