<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Concerns\FormatsIntervals;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AddressHistoryData extends Data
{
    use FormatsIntervals;

    public function __construct(
        #[DataCollectionOf(AddressData::class)]
        public DataCollection $addresses,
        public string $totalOccupancyTime,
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
            addresses: AddressData::collect($occupancies, DataCollection::class),
            totalOccupancyTime: self::toYearsMonths($person->total_occupancy_duration)
        );
    }
}
