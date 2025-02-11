<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\YearToDateWages\Data\YTDWage;
use App\Calculators\YearToDateWages\Enums\Frequency;
use App\Calculators\YearToDateWages\Enums\Type;
use App\Calculators\YearToDateWages\Requests\YTDWageCalculatorRequest;
use App\Calculators\YearToDateWages\YearToDateWage as Output;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use PHPUnit\Framework\Attributes\Group;
use Tests\TenantedTestCase;

#[Group('Calculators')]
abstract class YTDWageCalculator extends TenantedTestCase
{
    protected YTDWage $wage;

    protected Output $output;

    protected function setUp(): void
    {
        parent::setUp();

        Date::setTestNow('2023-06-06');

        $this->app->bind('request', fn () => Request::create('/', 'POST', [
            'financial_year_start' => '2023',
            'paid_to_date' => '2023-11-01',
            'frequency' => Frequency::Weekly->value,
            'type' => Type::Gross->value,
            'income' => 50000,
        ])->setUserResolver(fn () => $this->resolveActor('admin')));

        $this->wage = YTDWage::fromRequest($this->app->get(YTDWageCalculatorRequest::class));
        $this->output = new Output($this->wage);
    }
}
