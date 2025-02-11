<?php

namespace Tests\Unit\Lenders\FinanceOne\Commercial;

use App\Models\Application\Application;
use Database\Seeders\Tests\FinanceOneCommercialApplicationTestSeeder;
use PHPUnit\Framework\Attributes\Group;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('Lenders-Submission')]
#[Group('Lenders-FinanceOne')]
abstract class ApplicationSubmission extends TenantedTestCase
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
