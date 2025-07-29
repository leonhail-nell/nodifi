<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Concerns\FormatsIntervals;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonOccupancyHistoryData extends Data
{
    use FormatsIntervals;

    public function __construct(
        public string $totalOccupancyTime,
        public array $addresses,
    ) {}

    public static function fromPerson(Person $person): self
    {
        /**
         * @var \Illuminate\Support\Collection<array-key, \App\Models\Application\Occupancy> $occupancies
         */
        $occupancies = $person->occupancies
            ->sortByDesc->start_date
            ->values();

        return new self(
            addresses: $occupancies
                ->map(OccupancyData::fromOccupancy(...))
                ->toArray(),
            totalOccupancyTime: self::toYearsMonths($person->total_occupancy_duration)
        );
    }
}
