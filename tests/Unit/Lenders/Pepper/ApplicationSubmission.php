<?php

namespace Tests\Unit\Lenders\Pepper;

use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Consumer\PepperSeeder;
use PHPUnit\Framework\Attributes\Group;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('Lenders-Submission')]
#[Group('Lenders-Pepper')]
abstract class ApplicationSubmission extends TenantedTestCase
{
    protected Application $application;

    protected function setUp(): void
    {
        $this->travelTo('2022-11-01');

        parent::setUp();

        $this->seed(PepperSeeder::class);

        $this->application = Application::firstWhere('guid', PepperSeeder::APPLICATION_SECURED_PEPPER);
    }
}
