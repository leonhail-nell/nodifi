<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Data;

use App\Data\Data;
use App\Data\Integrations\Connector;
use App\Data\Integrations\ConnectorType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class UserConnectorsData extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        #[DataCollectionOf(ConnectorType::class)]
        public DataCollection $connectorTypes,
        #[DataCollectionOf(Connector::class)]
        public DataCollection $userConnectors,
    ) {
    }

    public static function fromUserConnectors(Collection $connectorTypes, Collection $connectors): static
    {
        return new static(
            ConnectorType::collection($connectorTypes),
            Connector::collection($connectors),
        );
    }
}
