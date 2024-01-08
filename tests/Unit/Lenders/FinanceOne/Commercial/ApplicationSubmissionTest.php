<?php

namespace Tests\Unit\Lenders\FinanceOne\Commercial;

use App\Models\Application\Application;
use Database\Seeders\Tests\FinanceOneCommercialApplicationTestSeeder;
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
        $this->travelTo('2023-05-21');

        parent::setUp();

        $this->seed(FinanceOneCommercialApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

    }
}
