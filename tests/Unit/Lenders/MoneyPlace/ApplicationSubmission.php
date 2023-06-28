<?php

namespace Tests\Unit\Lenders\MoneyPlace;

use App\Lenders\Integrations\MoneyPlace\Travelers\SubmissionTraveler;
use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-MoneyPlace
 */
abstract class ApplicationSubmission extends TenantedTestCase
{
    use InvokesActions;

    protected array $seeders = [
        SubmittableConsumerApplicationsTestSeeder::class,
    ];

    /** @var \App\Lenders\Integrations\MoneyPlace\Travelers\SubmissionTraveler */
    protected $traveler;

    protected function setUp(): void
    {
        parent::setUp();

        $this->traveler = SubmissionTraveler::make(
            Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_MONEY_PLACE)
        );
    }
}
