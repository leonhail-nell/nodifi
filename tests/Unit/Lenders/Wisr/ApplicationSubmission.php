<?php

namespace Tests\Unit\Lenders\Wisr;

use App\Lenders\Integrations\Wisr\Travelers\SubmissionTraveler;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Consumer\WisrSeeder;
use PHPUnit\Framework\Attributes\Group;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('Lenders-Submission')]
#[Group('Lenders-Wisr')]
abstract class ApplicationSubmission extends TenantedTestCase
{
    use InvokesActions;

    protected array $seeders = [
        WisrSeeder::class,
    ];

    /** @var \App\Lenders\Integrations\Wisr\Travelers\SubmissionTraveler */
    protected $traveler;

    protected function setUp(): void
    {
        $this->travelTo('2023-12-01');

        parent::setUp();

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
            Application::firstWhere('guid', WisrSeeder::APPLICATION_SECURED_WISR)->lenderSubmission
        );
    }
}
