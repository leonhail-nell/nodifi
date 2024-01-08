<?php

namespace Tests\Unit\Lenders\Money3;

use App\Lenders\Integrations\Money3\Travelers\SubmissionTraveler;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Tests\Concerns\InvokesActions;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 */
abstract class ApplicationSubmissionTest extends TenantedTestCase
{
    use InvokesActions;
    use MocksSnowflakes;

    protected Application $application;

    protected LenderSubmission $submission;

    /** @var \App\Lenders\Integrations\Money3\Travelers\SubmissionTraveler */
    protected $traveler;

    protected function setUp(): void
    {
        $this->travelTo('2022-11-01');

        parent::setUp();

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        $this->application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_MONEY_3);
        $this->submission = $this->application->lenderSubmission;

        $this->traveler = SubmissionTraveler::make($this->submission);
    }
}
