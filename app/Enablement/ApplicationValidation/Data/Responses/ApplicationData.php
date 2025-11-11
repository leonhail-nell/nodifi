<?php

declare(strict_types=1);

namespace App\Enablement\ApplicationValidation\Data\Responses;

use App\Data\Data;
use App\Enablement\ApplicationValidation\Enums\Location;
use App\Enablement\ApplicationValidation\Support\ValidationGroups;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Data\SpecificationResult;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicationData extends Data
{
    public function __construct(
        public int $validationIssues,
        /** @var \App\Enablement\ApplicationValidation\Data\Responses\LocationData[] $locations */
        public array $locations,
    ) {}

    public static function fromSpecificationResult(
        Application $application,
        ?SpecificationResult $result = null,
    ): self {
        return new self(
            validationIssues: count($result?->failures() ?: []),
            locations: collect($result?->messages() ?: [])
                ->map(fn ($message) => ValidationGroups::fromMessage(
                    application: $application,
                    message: $message,
                ))
                ->groupBy(fn ($group) => $group->location()->value)
                ->map(fn ($groups, $location) => LocationData::fromValidationGroups(
                    location: Location::from($location),
                    groups: $groups,
                ))
                ->values()
                ->all(),
        );
    }
}
