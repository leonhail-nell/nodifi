<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class ParsesDatesTest extends TestCase
{
    /**
     * @test
     *
     * @group SimpleKyc-Unit
     *
     * @dataProvider parsesDateStringsProvider
     */
    public function it_can_parse_date_strings(?string $given, ?string $expected): void
    {
        $mock = $this->getMockForTrait(ParsesDates::class);

        $date = $mock->parseDate($given);

        if (is_null($expected)) {
            $this->assertNull($date);
        } else {
            $this->assertInstanceOf(CarbonInterface::class, $date);
            $this->assertSame($expected, $date->toDateString());
        }
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     *
     * @dataProvider parsesDateArraysProvider
     */
    public function it_can_parse_date_arrays(array $parameters, ?string $expected): void
    {
        $mock = $this->getMockForTrait(ParsesDates::class);

        $date = $mock->parseDateArray($parameters);

        if (is_null($expected)) {
            $this->assertNull($date);
        } else {
            $this->assertInstanceOf(CarbonInterface::class, $date);
            $this->assertSame($expected, $date->toDateTimeString());
        }
    }

    public function parsesDateStringsProvider(): array
    {
        return [
            ['', null],
            [null, null],
            ['20 Jan 2022', '2022-01-20'],
            ['2022-01-20', '2022-01-20'],
            ['20-01-2022', '2022-01-20'],
            ['2022-01-17T16:26:47.4278673+11:00', '2022-01-17'],
        ];
    }

    public function parsesDateArraysProvider(): array
    {
        return [
            [[], null],
            [['Year' => '1958', 'Month' => '12', 'Day' => '22'], '1958-12-22 00:00:00'],
            [['Year' => '2021', 'Month' => '11', 'Day' => '5', 'Hour' => '10', 'Minute' => '48', 'Second' => '10'], '2021-11-05 10:48:10'],
        ];
    }
}
