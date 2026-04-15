<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Concerns\FormatsIntervals;
use App\Data\Data;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonOccupancyHistoryData extends Data
{
    use FormatsIntervals;

    private const REQUIRED_OCCUPANCY_HISTORY = 3;

    public function __construct(
        public array $addresses,
        public string $totalOccupancyTime,
        public bool $hasSufficientHistory = false,
    ) {}

    public static function fromPerson(Person $person): self
    {
        /**
         * @var Collection<array-key, Occupancy> $occupancies
         */
        $occupancies = $person->occupancies
            ->sortByDesc->start_date
            ->values();

        return new self(
            addresses: $occupancies
                ->map(OccupancyData::fromOccupancy(...))
                ->all(),
            totalOccupancyTime: self::toYearsMonths($person->total_occupancy_duration),
            hasSufficientHistory: $person->total_occupancy_duration->y >= self::REQUIRED_OCCUPANCY_HISTORY,
        );
    }
}
