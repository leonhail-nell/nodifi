<?php

namespace Tests\Unit\Lenders\FinanceOne;

use App\Models\Application\Application;
use App\Models\Application\Expense;
use Database\Seeders\Tests\FinanceOneConsumerApplicationTestSeeder;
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
        $this->withWorker(3)->travelTo('2022-11-01');

        parent::setUp();

        $this->seed(FinanceOneConsumerApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', FinanceOneConsumerApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
    }

    protected function cleanupNewLivingExpenses(Application $application): void
    {
        $application->expenses->first(fn (Expense $e) => $e->isLivingExpenses())->livingExpenses()->delete();
    }
}
