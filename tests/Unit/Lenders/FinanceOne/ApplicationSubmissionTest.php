<?php

namespace Tests\Unit\Lenders\FinanceOne;

use App\Models\Application\Application;
use Database\Seeders\Tests\FinanceOneConsumerApplicationTestSeeder;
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

        Carbon::setTestNow('2022-11-01');

        $this->seed(FinanceOneConsumerApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', FinanceOneConsumerApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
    }
}
