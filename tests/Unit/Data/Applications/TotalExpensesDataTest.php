<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\TotalExpensesData;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

class TotalExpensesDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_total_expenses_data()
    {
        $totalExpenses = TotalExpensesData::from(Application::factory()->withExpenses()->create());

        $this->assertInstanceOf(TotalExpensesData::class, $totalExpenses);
    }
}
