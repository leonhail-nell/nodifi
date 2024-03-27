<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class BusinessAndFacilityData extends Data
{
    public function __construct(
        public bool $hasBusinessStructureTree,
        public ConsolidatedGroupData $consolidatedGroup,
        #[DataCollectionOf(BusinessData::class)]
        public DataCollection $businesses,
    ) {
    }

    public static function fromDefaults(): self
    {
        return new static(
            hasBusinessStructureTree: false,
            consolidatedGroup: ConsolidatedGroupData::from(),
            businesses: BusinessData::collection([])
        );
    }
}
