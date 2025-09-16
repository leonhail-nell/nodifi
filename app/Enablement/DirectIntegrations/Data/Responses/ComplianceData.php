<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enablement\Data\IndividualDetailsData;
use App\Models\Application\Application;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ComplianceData extends Data
{
    public function __construct(
        /** @var \App\Enablement\Data\IndividualDetailsData[] $individuals */
        public array $individuals,
    ) {}

    public static function fromApplication(
        Application $application,
    ): self {
        return new self(
            individuals: $application
                ->peopleOnPartTree()
                ->map(fn ($person) => IndividualDetailsData::fromPerson(
                    person: $person,
                    part: $person->parentParts->first()
                ))
                ->all()
        );
    }
}
