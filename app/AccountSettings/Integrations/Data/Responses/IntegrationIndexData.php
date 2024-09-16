<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Data\Responses;

use App\Data\Data;
use App\Models\Application\ConnectorType;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Str;

#[TypeScript]
final class IntegrationIndexData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $slug,
        public string $lenderSlug,
        public bool $isEnabled,
        public bool $isLenderIntegration,
        /** @var string[] */
        public array $features,
    ) {}

    public static function fromConnectorType(User $user, ConnectorType $connectorType): static
    {
        return new self(
            id: $connectorType->id,
            name: $connectorType->name,
            slug: $connectorType->slug ?: '',
            lenderSlug: $connectorType->lender?->slug ?: '',
            isEnabled: filled($user->ownedConnectors->first->isType($connectorType)),
            isLenderIntegration: filled($connectorType->lender_id),
            features: $connectorType
                ->lenderFeatures()
                ->map(fn ($feature) => Str::of($feature->name)->snake()->replace('_', ' ')->title()->toString())
                ->all(),
        );
    }
}
