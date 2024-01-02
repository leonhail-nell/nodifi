<?php

namespace Tests\Unit\Lenders\Wisr;

use App\Lenders\Integrations\Wisr\Travelers\SubmissionTraveler;
use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 */
abstract class ApplicationSubmission extends TenantedTestCase
{
    use InvokesActions;

    protected array $seeders = [
        SubmittableConsumerApplicationsTestSeeder::class,
    ];

    /** @var \App\Lenders\Integrations\Wisr\Travelers\SubmissionTraveler */
    protected $traveler;

    protected function setUp(): void
    {
        parent::setUp();

        Date::setTestNow('2023-12-01');

        $this->app->config->set([
            'services.wisr.settings' => [
                'request_rate_estimate' => [
                    'sleep' => 0,
                ],
                'check_rate_estimate' => [
                    'sleep' => 0,
                ],
                'submit_loan' => [
                    'sleep' => 0,
                ],
                'check_loan_application' => [
                    'sleep' => 0,
                ],
            ],
        ]);

        $this->traveler = SubmissionTraveler::make(
            Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_WISR)->lenderSubmission
        );
    }
}
