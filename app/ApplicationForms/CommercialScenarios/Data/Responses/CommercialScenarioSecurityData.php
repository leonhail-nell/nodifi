<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses;

use App\Data\Data;
use App\Models\Application\CommercialScenarioSecurity;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CommercialScenarioSecurityData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $key,
        public readonly string $description,
        public readonly string $descriptionWithKey,
        public string $comments,
        /** @var string[] $people */
        public array $people,
        /** @var string[] $businesses */
        public array $businesses,
        public string $ownerName,
        public bool $hasFacilities,
    ) {}

    public static function fromCommercialScenarioSecurity(CommercialScenarioSecurity $security): self
    {
        return new self(
            id: $security->id,
            key: $security->key,
            description: $security->description,
            descriptionWithKey: $security->key
                ? sprintf('%s. %s', $security->key, $security->description)
                : $security->description,
            comments: $security->comments,
            people: $security->people->pluck('id')->values()->toArray(),
            businesses: $security->businesses->pluck('id')->values()->toArray(),
            ownerName: $security->owner_names ?? '',
            hasFacilities: $security->facilities->isNotEmpty(),
        );
    }
}
