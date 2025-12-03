<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses\PrintConfig;

use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PrintConfigData extends Data
{
    public function __construct(
        /** @var \App\Enablement\Data\Responses\PrintConfig\IdentifierData[] $structures */
        public array $structures,
        /** @var \App\Enablement\Data\Responses\PrintConfig\IdentifierData[] $businesses */
        public array $businesses,
        /** @var \App\Enablement\Data\Responses\PrintConfig\IdentifierData[] $people */
        public array $people,
    ) {}

    public static function fromApplication(Application $application): static
    {
        $tree = PartTree::make($application);

        return new self(
            structures: collect()
                ->pushWhen(filled($primary = $application->loan?->primaryStructure()), $primary)
                ->push(...($application->loan?->specialPurposeVehicles() ?: []))
                ->map(IdentifierData::fromPart(...))
                ->all(),
            businesses: $tree->businesses()
                ->map(IdentifierData::fromBusiness(...))
                ->all(),
            people: $tree->people()
                ->map(IdentifierData::fromPerson(...))
                ->all()
        );
    }
}
