<?php

namespace Tests\Unit\Lenders\Money3;

use App\Lenders\Integrations\Money3\Travelers\SubmissionTraveler;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Carbon;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 */
abstract class ApplicationSubmissionTest extends TenantedTestCase
{
    use InvokesActions;

    protected Application $application;

    protected LenderSubmission $submission;

    /** @var \App\Lenders\Integrations\Money3\Travelers\SubmissionTraveler */
    protected $traveler;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2022-11-01');

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        $this->application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_MONEY_3);
        $this->submission = $this->application->lenderSubmission;

        $this->traveler = SubmissionTraveler::make($this->submission);
    }
}
