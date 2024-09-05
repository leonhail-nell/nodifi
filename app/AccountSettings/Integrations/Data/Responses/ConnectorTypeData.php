<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Data\Responses;

use App\Data\Data;
use App\Models\Application\ConnectorType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Str;

#[TypeScript]
final class ConnectorTypeData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $slug,
        public string $lenderSlug,
        /** @var string[] */
        public array $features,
        public bool $isLenderIntegration,
    ) {}

    public static function fromConnectorType(ConnectorType $connectorType): static
    {
        return new self(
            id: $connectorType->id,
            name: $connectorType->name,
            slug: $connectorType->slug ?: '',
            lenderSlug: $connectorType->lender?->slug ?: '',
            features: $connectorType
                ->lenderFeatures()
                ->map(fn ($feature) => Str::of($feature->name)->snake()->replace('_', ' ')->title()->toString())
                ->all(),
            isLenderIntegration: filled($connectorType->lender_id),
        );
    }
}
