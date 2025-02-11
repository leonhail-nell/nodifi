<?php

namespace Tests\Unit\Lenders\SocietyOne;

use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Consumer\SocietyOneSeeder;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Group;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('Lenders-Submission')]
#[Group('Lenders-SocietyOne')]
abstract class ApplicationSubmission extends TenantedTestCase
{
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2023-08-03');

        $this->seed(SocietyOneSeeder::class);

        $this->application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
    }
}
