<?php

namespace Tests\Unit\Lenders\Money3;

use App\Lenders\Integrations\Money3\Travelers\SubmissionTraveler;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use Database\Seeders\Tests\Applications\Consumer\Money3Seeder;
use PHPUnit\Framework\Attributes\Group;
use Tests\Concerns\InvokesActions;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('Lenders-Submission')]
#[Group('Lenders-Money3')]
abstract class ApplicationSubmission extends TenantedTestCase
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

        $this->seed(Money3Seeder::class);

        $this->application = Application::firstWhere('guid', Money3Seeder::APPLICATION_SECURED_MONEY_3);
        $this->submission = $this->application->lenderSubmission;

        $this->traveler = SubmissionTraveler::make($this->submission);
    }
}
