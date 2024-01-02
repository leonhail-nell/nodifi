<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\Enum\Frequency;
use App\Calculators\Enum\Type;
use App\Calculators\Requests\YTDWageCalculatorRequest;
use App\Calculators\Responses\YTDWageCalculatorResponse;
use App\Http\Controllers\YTDWageCalculatorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Calculators
 */
class YTDWageCalculatorTest extends TenantedTestCase
{
    use MatchesSnapshots;

    public function setUp(): void
    {
        Date::setTestNow('2023-06-01');
        parent::setUp();
    }

    /** @test */
    public function it_calculates_the_wage_correctly()
    {
        $this->assertMatchesJsonSnapshot($this->calculate()->toResponse(request())->getData());
    }

    /**
     * @test
     *
     * @dataProvider frequencyProvider
     */
    public function it_calculates_the_wage_in_all_cycles(Frequency $frequency)
    {
        $result = $this->calculate([
            'financial_year_start' => '2027',
            'paid_to_date' => '2028-08-13',
            'frequency' => $frequency->value,
            'type' => Type::Gross->value,
            'income' => 70000,
        ]);

        $this->assertMatchesJsonSnapshot($result->toResponse(request())->getData());
    }

    /**
     * @test
     *
     * @dataProvider zeroDaysProvider
     */
    public function it_calculates_ytd_monthly_with_zero_days_to_date(
        Frequency $frequency,
        string $expected
    ) {
        $result = $this->calculate([
            'financial_year_start' => '2023',
            'paid_to_date' => '2023-06-30',
            'frequency' => $frequency->value,
            'type' => Type::Gross->value,
            'income' => 5000,
        ]);

        $this->assertEquals($expected, $result->toResponse(request())->getData(assoc: true)['data']['ytdMonthly']);
    }

    /**
     * @test
     *
     * @dataProvider frequencyProvider
     */
    public function it_calculates_wage_with_no_income(Frequency $frequency)
    {
        $result = $this->calculate([
            'financial_year_start' => '2023',
            'paid_to_date' => '2023-06-30',
            'frequency' => $frequency->value,
            'type' => Type::Gross->value,
            'income' => 0,
        ]);

        $this->assertEquals('0.00', $result->toResponse(request())->getData(assoc: true)['data']['ytdMonthly']);
    }

    /**
     * @test
     *
     * @dataProvider maxYearProvider
     */
    public function it_calculates_wage_with_max_financial_year(
        Frequency $frequency,
        string $expected
    ) {
        $result = $this->calculate([
            'financial_year_start' => '2030',
            'paid_to_date' => '2030-10-16',
            'frequency' => $frequency->value,
            'type' => Type::Gross->value,
            'income' => 100000,
        ]);

        $this->assertEquals($expected, $result->toResponse(request())->getData(assoc: true)['data']['ytdMonthly']);
    }

    /** @test */
    public function it_calculates_ytd_amount_with_one_days_to_date()
    {
        $result = $this->calculate([
            'financial_year_start' => '2030',
            'paid_to_date' => '2030-07-01',
            'frequency' => Frequency::Monthly->value,
            'type' => Type::Gross->value,
            'income' => 55000.00,
        ]);

        $this->assertSame([
            'amountPerCycle' => '55000.00',
            'annualisedAmount' => '660000.00',
            'ytdMonthly' => '55000.00',
        ], $result->toResponse(request())->getData(assoc: true)['data']);
    }

    private function calculate(array $request = []): YTDWageCalculatorResponse
    {
        $this->app->bind('request', fn () => Request::create('/', 'POST', $request ?: [
            'financial_year_start' => '2023',
            'paid_to_date' => '2023-11-01',
            'frequency' => Frequency::Weekly->value,
            'type' => Type::Gross->value,
            'income' => 50000,
        ])->setUserResolver(fn () => $this->resolveActor('admin')));

        return $this->app->get(YTDWageCalculatorController::class)->__invoke(
            $this->app->get(YTDWageCalculatorRequest::class)
        );
    }

    public function maxYearProvider(): iterable
    {
        yield 'Weekly' => [
            Frequency::Weekly,
            '27083.33',
        ];
        yield 'Fortnightly' => [
            Frequency::Fortnightly,
            '27083.33',
        ];
        yield 'Bi-Monthly' => [
            Frequency::BiMonthly,
            '25000.00',
        ];
        yield 'Monthly' => [
            Frequency::Monthly,
            '25000.00',
        ];
    }

    public function zeroDaysProvider(): iterable
    {
        yield 'Weekly' => [
            Frequency::Weekly,
            '0.00',
        ];
        yield 'Fortnightly' => [
            Frequency::Fortnightly,
            '0.00',
        ];
        yield 'Bi-Monthly' => [
            Frequency::BiMonthly,
            '416.66',
        ];
        yield 'Monthly' => [
            Frequency::Monthly,
            '416.67',
        ];
    }

    public function frequencyProvider(): iterable
    {
        yield 'Weekly' => [
            Frequency::Weekly,
        ];
        yield 'Fortnightly' => [
            Frequency::Fortnightly,
        ];
        yield 'Bi-Monthly' => [
            Frequency::BiMonthly,
        ];
        yield 'Monthly' => [
            Frequency::Monthly,
        ];
    }
}
