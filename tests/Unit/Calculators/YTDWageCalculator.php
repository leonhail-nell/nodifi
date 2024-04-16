<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\Data\YTDWage;
use App\Calculators\Enums\Frequency;
use App\Calculators\Enums\Type;
use App\Calculators\Requests\YTDWageCalculatorRequest;
use App\Calculators\YTDWageCalculator as Output;
use Illuminate\Http\Request;
use Tests\TenantedTestCase;

/**
 * @group Calculators
 */
abstract class YTDWageCalculator extends TenantedTestCase
{
    protected YTDWage $wage;

    protected Output $output;

    protected function setUp(): void
    {
        parent::setUp();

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
