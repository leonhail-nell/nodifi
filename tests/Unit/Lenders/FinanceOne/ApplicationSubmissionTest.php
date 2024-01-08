<?php

namespace Tests\Unit\Lenders\FinanceOne;

use App\Models\Application\Application;
use Database\Seeders\Tests\FinanceOneConsumerApplicationTestSeeder;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 */
abstract class ApplicationSubmissionTest extends TenantedTestCase
{
    use MocksSnowflakes;

    protected Application $application;

    protected function setUp(): void
    {
        $this->withWorker(3)->travelTo('2022-11-01');

        parent::setUp();

        $this->seed(FinanceOneConsumerApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', FinanceOneConsumerApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
    }
}
