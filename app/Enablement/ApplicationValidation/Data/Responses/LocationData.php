<?php

declare(strict_types=1);

namespace App\Enablement\ApplicationValidation\Data\Responses;

use App\Data\Data;
use App\Enablement\ApplicationValidation\Enums\Location;
use App\Enablement\ApplicationValidation\Support\ValidationGroups;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LocationData extends Data
{
    public function __construct(
        public Location $location,
        /** @var SectionData[] $sections */
        public array $sections,
    ) {}

    /**
     * @param  Collection<array-key, ValidationGroups>  $groups
     */
    public static function fromValidationGroups(
        Location $location,
        Collection $groups,
    ): self {
        return new self(
            location: $location,
            sections: $groups
                ->groupBy->primaryGroup()
                ->map(SectionData::fromPrimaryGroups(...))
                ->values()
                ->all(),
        );
    }
}
