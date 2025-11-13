<?php

declare(strict_types=1);

namespace App\Values;

use App\Data\DateTuple;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use LogicException;

final readonly class DateWindows
{
    public function __construct(
        /** @param  Collection<array-key, \App\Data\DateTuple>  $tuples */
        private Collection $tuples,
        private ?CarbonInterface $start = null,
        private ?CarbonInterface $end = null,
    ) {}

    /**
     * @param  Collection<array-key, \App\Data\DateTuple>  $tuples
     */
    public static function collect(Collection $tuples): self
    {
        return new self($tuples);
    }

    public function between(CarbonInterface $start, CarbonInterface $end): self
    {
        return new self(
            $this->tuples,
            $start,
            $end
        );
    }

    public function all(): Collection
    {
        return $this->tuples;
    }

    /**
     * Maps any overlapping date tuples into single tuples of the contiguous range
     */
    public function overlap(): self
    {
        $merged = $this->filteredTuples()
            ->sortBy([
                ['endDate', 'desc'],
                ['startDate', 'asc'],
            ])
            ->values()
            ->chunkWhile(function (DateTuple $tuple, int $key, Collection $chunk) {
                // Find the max end date in the current chunk so far
                $minStartDate = collect($chunk)->min(fn (DateTuple $tuple) => $tuple->startDate);
                $maxEndDate = collect($chunk)->max(fn (DateTuple $tuple) => $tuple->endDate);

                return $tuple->startDate->lessThanOrEqualTo($maxEndDate?->copy()->addDay() ?? now()) && $tuple->endDate->greaterThanOrEqualTo($minStartDate->copy()->subDay());
            })->map(function (Collection $chunk) {
                // Find the max end date in the current chunk so far
                $minStartDate = collect($chunk)->min(fn (DateTuple $tuple) => $tuple->startDate);
                $maxEndDate = collect($chunk)->max(fn (DateTuple $tuple) => $tuple->endDate);

                return DateTuple::fromDates(
                    startDate: $minStartDate,
                    endDate: $maxEndDate,
                );
            });

        return new self(
            $merged
        );
    }

    /**
     * Returns any missing date tuples between the set start and end dates
     *
     * @param  bool  $includeLatest  Whether to include the latest missing period up to now (eg. may separate current from previous)
     * @return Collection<array-key, \App\Data\DateTuple>
     */
    public function missing(bool $includeLatest = true): Collection
    {
        if (is_null($this->start) || is_null($this->end)) {
            throw new LogicException('Start and end dates must be set to calculate missing date tuples');
        }

        $activeTuples = $this->overlap();
        $missingTuples = collect();

        // If there is a single active tuple that covers the entire range, return no missing tuples
        if ($activeTuples->tuples->count() === 1
            && $activeTuples->earliest()?->startDate->lessThanOrEqualTo($this->start)
            && $activeTuples->earliest()->endDate->greaterThanOrEqualTo($this->end)
        ) {
            return $missingTuples;
        }

        if (filled($activeTuples->latest()) && $activeTuples->latest()->endDate->lessThan($this->end)) {
            $missingTuples->push(
                DateTuple::fromDates(
                    startDate: $activeTuples->latest()->endDate->copy()->addDay(),
                    endDate: $this->end,
                )
            );
        }

        if (filled($activeTuples->earliest()) && $activeTuples->earliest()->startDate->greaterThan($this->start)) {
            $missingTuples->push(
                DateTuple::fromDates(
                    startDate: $this->start,
                    endDate: $activeTuples->earliest()->startDate->copy()->subDay(),
                )
            );
        }

        $activeTuples->tuples->sliding(2)->each(function ($pair) use (&$missingTuples) {
            /** @var \App\Data\DateTuple $firstTuple */
            $firstTuple = $pair->first();

            /** @var \App\Data\DateTuple $secondTuple */
            $secondTuple = $pair->last();

            $missingTuples->push(
                DateTuple::fromDates(
                    startDate: $secondTuple->endDate->copy()->addDay(),
                    endDate: $firstTuple->startDate->copy()->subDay(),
                )
            );
        });

        // If we have no missing tuples - we have missing coverage on full window
        if ($missingTuples->isEmpty()) {
            return collect([
                DateTuple::fromDates(
                    startDate: $this->start,
                    endDate: $this->end,
                ),
            ]);
        }

        return $missingTuples
            ->sortByDesc('endDate')
            ->values();
    }

    /**
     * Returns the latest date tuple
     */
    public function latest(): ?DateTuple
    {
        return $this->tuples
            ->sortByDesc('endDate')
            ->first();
    }

    /**
     * Returns the earliest date tuple
     */
    public function earliest(): ?DateTuple
    {
        return $this->tuples
            ->sortByDesc('endDate')
            ->last();
    }

    /**
     * Applies any start/end filters to the tuples if they are set
     *
     * @return Collection<array-key, \App\Data\DateTuple>
     */
    private function filteredTuples(): Collection
    {
        return $this->tuples
            ->when(
                filled($this->start),
                fn ($tuples) => $tuples->filter(fn (DateTuple $tuple) => $tuple->endDate->greaterThanOrEqualTo($this->start ?? throw new LogicException('Start date is not set'))),
            )
            ->when(
                filled($this->end),
                fn ($tuples) => $tuples->filter(fn (DateTuple $tuple) => $tuple->startDate->lessThanOrEqualTo($this->end ?? throw new LogicException('End date is not set'))),
            );
    }
}
