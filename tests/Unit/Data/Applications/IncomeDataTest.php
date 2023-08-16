<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\IncomeData;
use App\Models\Application\Income;
use Tests\TenantedTestCase;

class IncomeDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_income_data()
    {
        $income = Income::factory()->consumerIndividual()->create([
            'income_situation' => null,
            'employment_on_probation' => null,
            'estimated_term_in_months' => null,
            'self_employed_date_registered_gst' => null,
        ]);

        $incomeTest = IncomeData::from($income);

        $this->assertInstanceOf(IncomeData::class, $incomeTest);
    }
}
