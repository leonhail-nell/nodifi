<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\CredentialsAdapters;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\AccountSettings\Integrations\Enums\FieldType;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Morris\Credentials\Morris;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;

final readonly class MorrisCredentialsAdapter implements AdaptsCredentials
{
    public function toFields(ConnectorType $connectorType, ?Connector $connector = null): array
    {
        return [
            new FieldData(
                type: FieldType::Text,
                label: 'Full Name',
                name: 'broker-name',
                value: $connector->settings->brokerName ?? '',
            ),
            new FieldData(
                type: FieldType::Phone,
                label: 'Mobile',
                name: 'broker-phone',
                value: $connector->settings->brokerPhone ?? '',
            ),
            new FieldData(
                type: FieldType::Email,
                label: 'Email',
                name: 'broker-email',
                value: $connector->settings->brokerEmail ?? '',
            ),
        ];
    }

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials
    {
        return Morris::make($payload);
    }
}
