<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Contracts;

use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\Lenders\Credentials\Credentials;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;

interface AdaptsCredentials
{
    /**
     * @return FieldData[]
     */
    public function toFields(ConnectorType $connectorType, ?Connector $connector): array;

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials;
}
