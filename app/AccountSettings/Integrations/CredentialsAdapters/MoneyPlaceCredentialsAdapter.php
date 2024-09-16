<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\CredentialsAdapters;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\AccountSettings\Integrations\Enums\FieldType;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\MoneyPlace\Credentials\MoneyPlace;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;

final readonly class MoneyPlaceCredentialsAdapter implements AdaptsCredentials
{
    public function toFields(ConnectorType $connectorType, ?Connector $connector = null): array
    {
        return [
            new FieldData(
                type: FieldType::Text,
                label: 'API Access Code',
                name: 'broker-code',
                value: $connector->settings->brokerCode ?? '',
            ),
        ];
    }

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials
    {
        return MoneyPlace::make($payload);
    }
}
