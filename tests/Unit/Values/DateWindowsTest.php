<?php

declare(strict_types=1);

use App\Data\DateTuple;
use App\Values\DateWindows;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Tests\TestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TestCase::class);

describe(DateWindows::class, function () {
    beforeEach(function () {
        Date::setTestNow('2020-06-25');
        $this->freezeTime();
    });

    it('throws an exception when retrieving missing tuples without start or end dates set', function () {
        withoutExceptionHandling();

        DateWindows::collect(collect([
            DateTuple::fromDates(
                startDate: Carbon::parse('2018-01-01'),
                endDate: Carbon::parse('2018-06-25'),
            ),
        ]))->missing();
    })->throws(LogicException::class, 'Start and end dates must be set to calculate missing date tuples');

    it('finds the missing date ranges from a collection date tuples within a specific period', function (CarbonInterface $startDate, ?CarbonInterface $endDate, Collection $activeTuples, int $expectedCount, Collection $expectedTuples) {
        expect(DateWindows::collect($activeTuples)->between($startDate, $endDate)->missing())
            ->toHaveCount($expectedCount)
            ->each(fn ($tuple, int $index) => $tuple
                ->startDate->toDateString()->toBe($expectedTuples->get($index)->startDate->toDateString())
                ->endDate->toDateString()->toBe($expectedTuples->get($index)->endDate->toDateString())
            );
    })->with([
        'Single time range in middle of start and end date' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-01-02'),
                    endDate: Carbon::parse('2018-06-25'),
                ),
            ]),
            'expectedCount' => 2,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-06-26'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2018-01-01'),
                ),
            ]),
        ],
        'Single time range in before end date expected' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2019-06-24'),
                ),
            ]),
            'expectedCount' => 1,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-06-25'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
            ]),
        ],
        'Single time range in after start date expected' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-06-25'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
            ]),
            'expectedCount' => 1,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2019-06-24'),
                ),
            ]),
        ],
        'Single time range in exceeding both times expected' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2016-06-25'),
                    endDate: Carbon::parse('2021-06-25'),
                ),
            ]),
            'expectedCount' => 0,
            'expectedTuples' => collect(),
        ],
        'Active tuples outside of the expected time span' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2015-06-25'),
                    endDate: Carbon::parse('2016-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2021-06-25'),
                    endDate: Carbon::parse('2022-06-25'),
                ),
            ]),
            'expectedCount' => 1,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
            ]),
        ],
        'All inclusive time ranges without end date' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2018-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2019-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-06-25'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
            ]),
            'expectedCount' => 0,
            'expectedTuples' => collect(),
        ],
        'With missing date intervals at start of collection' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2018-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2016-06-25'),
                    endDate: Carbon::parse('2019-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-06-25'),
                    endDate: Carbon::parse('2019-06-25'),
                ),
            ]),
            'expectedCount' => 1,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-06-26'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
            ]),
        ],
        'With missing date intervals at end of collection range' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-01-01'),
                    endDate: Carbon::parse('2019-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-06-25'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
            ]),
            'expectedCount' => 1,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2017-12-31'),
                ),
            ]),
        ],
        'With missing date intervals in between middle range of maximum' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-01-01'),
                    endDate: Carbon::parse('2018-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-01-01'),
                    endDate: Carbon::parse('2019-06-25'),
                ),
            ]),
            'expectedCount' => 3,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-06-26'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-06-26'),
                    endDate: Carbon::parse('2018-12-31'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2017-12-31'),
                ),
            ]),
        ],
        'With complex overlapping intervals with both middle range and duplicated time periods' => [
            'startDate' => Carbon::parse('2017-06-25'),
            'endDate' => Carbon::parse('2020-06-25'),
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-01-01'),
                    endDate: Carbon::parse('2018-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-01-01'),
                    endDate: Carbon::parse('2018-05-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-03-01'),
                    endDate: Carbon::parse('2018-05-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-02-01'),
                    endDate: Carbon::parse('2019-04-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-01-02'),
                    endDate: Carbon::parse('2019-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-01-02'),
                    endDate: Carbon::parse('2019-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-01-01'),
                    endDate: Carbon::parse('2019-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-01-01'),
                    endDate: Carbon::parse('2019-06-20'),
                ),
            ]),
            'expectedCount' => 3,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-06-26'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-06-26'),
                    endDate: Carbon::parse('2018-12-31'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-06-25'),
                    endDate: Carbon::parse('2017-12-31'),
                ),
            ]),
        ],
    ]);

    it('merges overlapping date ranges of date tuples provided', function (Collection $activeTuples, int $expectedCount, Collection $expectedTuples) {
        expect(DateWindows::collect($activeTuples)->overlap()->all())
            ->toHaveCount($expectedCount)
            ->each(fn ($tuple, int $index) => $tuple
                ->startDate->toDateString()->toBe($expectedTuples->get($index)->startDate->toDateString())
                ->endDate->toDateString()->toBe($expectedTuples->get($index)->endDate->toDateString())
            );
    })->with([
        'Overlapping date ranges' => [
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-01-01'),
                    endDate: Carbon::parse('2018-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-03-01'),
                    endDate: Carbon::parse('2018-09-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-08-01'),
                    endDate: Carbon::parse('2018-12-25'),
                ),
            ]),
            'expectedCount' => 1,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-01-01'),
                    endDate: Carbon::parse('2018-12-25'),
                ),
            ]),
        ],
        'Lots of unordered overlapping date ranges' => [
            'activeTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-06-26'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-05-01'),
                    endDate: Carbon::parse('2019-12-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-01-01'),
                    endDate: Carbon::parse('2018-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-03-01'),
                    endDate: Carbon::parse('2018-09-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-08-01'),
                    endDate: Carbon::parse('2018-12-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-05-01'),
                    endDate: Carbon::parse('2018-02-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2019-01-01'),
                    endDate: Carbon::parse('2019-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2018-11-01'),
                    endDate: Carbon::parse('2019-03-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('1991-11-01'),
                    endDate: Carbon::parse('1999-01-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('1994-11-01'),
                    endDate: Carbon::parse('2002-01-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2021-11-01'),
                    endDate: Carbon::parse('2025-01-25'),
                ),
            ]),
            'expectedCount' => 3,
            'expectedTuples' => collect([
                DateTuple::fromDates(
                    startDate: Carbon::parse('2021-11-01'),
                    endDate: Carbon::parse('2025-01-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('2017-05-01'),
                    endDate: Carbon::parse('2020-06-25'),
                ),
                DateTuple::fromDates(
                    startDate: Carbon::parse('1991-11-01'),
                    endDate: Carbon::parse('2002-01-25'),
                ),
            ]),
        ],
    ]);
});
