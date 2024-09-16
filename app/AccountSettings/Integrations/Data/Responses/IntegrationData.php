<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Data\Responses;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\Data\Data;
use App\Models\Application\ConnectorType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\User;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IntegrationData extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public string $id,
        public string $name,
        public string $slug,
        public string $lenderSlug,
        public bool $isEnabled,
        public bool $isLenderIntegration,
        /** @var string[] */
        public array $features,
        /** @var array<\App\AccountSettings\Integrations\Data\Responses\FieldData> */
        public array $fields,
    ) {}

    public static function fromUserAndConnectorTypeAndAdapter(
        User $user,
        ConnectorType $connectorType,
        AdaptsCredentials $adapter,
    ): static {
        return new self(
            id: $connectorType->id,
            name: $connectorType->name,
            slug: $connectorType->slug ?: '',
            lenderSlug: $connectorType->lender?->slug ?: '',
            isEnabled: filled($connector = $user->ownedConnectors->first->isType($connectorType)),
            isLenderIntegration: filled($connectorType->lender_id),
            features: $connectorType
                ->lenderFeatures()
                ->map(fn ($feature) => Str::of($feature->name)->snake()->replace('_', ' ')->title()->toString())
                ->all(),
            fields: $adapter->toFields($connectorType, $connector),
        );
    }
}
