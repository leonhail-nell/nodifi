<?php

declare(strict_types=1);

namespace App\Data\Integrations;

use App\Models\Application\Connector as ConnectorModel;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Connector extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public string $id,
        public string $ownerUserId,
        public ConnectorType $type,
    ) {
    }

    public static function fromConnector(ConnectorModel $connector): self
    {
        return new self(
            $connector->id,
            $connector->owner_user_id,
            ConnectorType::fromConnectorType($connector->type),
        );
    }
}
