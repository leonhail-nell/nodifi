<?php

namespace Tests\Unit\Lenders\FinanceOne\Commercial;

use App\Models\Application\Application;
use Database\Seeders\Tests\FinanceOneCommercialApplicationTestSeeder;
use Illuminate\Support\Carbon;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 */
abstract class ApplicationSubmissionTest extends TenantedTestCase
{
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2023-05-21');

        $this->seed(FinanceOneCommercialApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

    }
}
