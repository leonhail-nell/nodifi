<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\CredentialsAdapters;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\AccountSettings\Integrations\Enums\FieldType;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;

final readonly class SocietyOneCredentialsAdapter implements AdaptsCredentials
{
    public function toFields(ConnectorType $connectorType, ?Connector $connector = null): array
    {
        return [
            new FieldData(
                type: FieldType::Text,
                label: 'Broker ID',
                name: 'broker-id',
                value: $connector->settings->brokerId ?? '',
            ),
            new FieldData(
                type: FieldType::Text,
                label: 'Aggregator ID',
                name: 'aggregator-id',
                value: $connector->settings->aggregatorId ?? '',
            ),
            new FieldData(
                type: FieldType::Password,
                label: 'API Key',
                name: 'api-key',
                isMaskingInput: filled($connector),
            ),
        ];
    }

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials
    {
        return SocietyOne::make($payload);
    }
}
