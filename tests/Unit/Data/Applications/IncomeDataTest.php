<?php

declare(strict_types=1);

use App\Data\Applications\IncomeData;
use App\Models\Application\Income;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Data');

it('creates and returns the correct income data', function () {
    $income = Income::factory()->consumerIndividual()->create([
        'income_situation' => null,
        'employment_on_probation' => null,
        'estimated_term_in_months' => null,
        'self_employed_date_registered_gst' => null,
    ]);

    $incomeTest = IncomeData::from($income);

    $this->assertInstanceOf(IncomeData::class, $incomeTest);
});
