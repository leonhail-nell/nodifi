<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Data\Responses;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\Data\Data;
use App\Models\Application\ConnectorType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IntegrationData extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public ConnectorTypeData $connectorType,
        public ?ConnectorData $connector,
        /** @var array<\App\AccountSettings\Integrations\Data\Responses\FieldData> */
        public array $fields,
    ) {}

    public static function fromUserAndConnectorType(
        User $user,
        ConnectorType $connectorType,
    ): static {
        return new self(
            connectorType: ConnectorTypeData::fromConnectorType($connectorType),
            connector: ConnectorData::tryFrom($user
                ->ownedConnectors
                ->firstWhere('connector_type_id', $connectorType->id)
            ),
            fields: [],
        );
    }

    public static function fromUserAndConnectorTypeAndAdapter(
        User $user,
        ConnectorType $connectorType,
        AdaptsCredentials $adapter,
    ): static {
        return new self(
            connectorType: ConnectorTypeData::fromConnectorType($connectorType),
            connector: ConnectorData::tryFrom($connector = $user
                ->ownedConnectors
                ->firstWhere('connector_type_id', $connectorType->id)
            ),
            fields: $adapter->toFields($connectorType, $connector),
        );
    }
}
