<?php

namespace Tests\Unit\DataTransferObjects;

use App\DataTransferObjects\Dashboard\Metric;
use App\DataTransferObjects\Dashboard\Metrics\Interval;
use Tests\TestCase;

/**
 * @group Dashboard
 * @group Dashboard-Metrics
 */
class DashboardTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider intervalFormatProvider
     */
    public function it_correctly_formats_a_metric_interval(
        int $interval,
        string $unit,
        string $serialisedLabel,
        string $serialisedUnit,
    ): void {
        $interval = new Interval([
            'interval' => $interval,
            'unit' => $unit,
        ]);

        tap($interval->toArray(), function (array $serialised) use ($serialisedLabel, $serialisedUnit) {
            $this->assertSame($serialisedLabel, $serialised['label']);
            $this->assertSame($serialisedUnit, $serialised['unit']);
        });
    }

    /**
     * @test
     *
     * @dataProvider metricFormatProvider
     */
    public function it_correctly_formats_metric_labels(
        mixed $label,
        string $serialised,
    ): void {
        $metric = new Metric([
            'label' => $label,
            'interval' => [
                'interval' => 1,
                'unit' => 'days',
            ],
        ]);

        $this->assertSame($serialised, $metric->toArray()['label']);
    }

    public static function intervalFormatProvider(): array
    {
        return [
            '0 days' => [0, 'days', '0 days', 'Days'],
            '1 day' => [1, 'days', '1 day', 'Days'],
            '10 days' => [10, 'days', '10 days', 'Days'],
            '1 week' => [1, 'weeks', '1 week', 'Weeks'],
            '5 weeks' => [5, 'weeks', '5 weeks', 'Weeks'],
            '1 year' => [1, 'years', '1 year', 'Years'],
            '2 years' => [2, 'years', '2 years', 'Years'],
        ];
    }

    public static function metricFormatProvider(): array
    {
        return [
            'Integer' => [1, '1'],
            'String' => ['3.5%', '3.5%'],
        ];
    }
}
