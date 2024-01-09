<?php

declare(strict_types=1);

use App\Data\Applications\TotalExpensesData;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates and returns the correct total expenses data', function () {
    $application = Application::factory()->withExpenses()->create();

    $totalExpenses = TotalExpensesData::from($application->expenses);

    $this->assertInstanceOf(TotalExpensesData::class, $totalExpenses);
});
