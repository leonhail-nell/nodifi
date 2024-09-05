<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Data\Responses;

use App\Data\Data;
use App\Models\Application\Connector;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ConnectorData extends Data
{
    public function __construct(
        public string $id,
    ) {}

    public static function fromConnector(Connector $connector): static
    {
        return new self(
            id: $connector->id
        );
    }
}
