<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\CredentialsAdapters;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\AccountSettings\Integrations\Enums\FieldType;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Money3\Credentials\Money3;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;

final readonly class Money3CredentialsAdapter implements AdaptsCredentials
{
    public function toFields(ConnectorType $connectorType, ?Connector $connector = null): array
    {
        return [
            new FieldData(
                type: FieldType::Text,
                label: 'Broker First Name',
                name: 'broker-firstname',
                value: $connector->settings->brokerFirstname ?? '',
            ),
            new FieldData(
                type: FieldType::Text,
                label: 'Broker Last Name',
                name: 'broker-lastname',
                value: $connector->settings->brokerLastname ?? '',
            ),
            new FieldData(
                type: FieldType::Text,
                label: 'Company Name',
                name: 'company-name',
                value: $connector->settings->companyName ?? '',
            ),
            new FieldData(
                type: FieldType::Text,
                label: 'Company ID',
                name: 'company-id',
                value: (string) ($connector->settings->companyId ?? ''),
            ),
            new FieldData(
                type: FieldType::Text,
                label: 'Broker ID',
                name: 'broker-id',
                value: (string) ($connector->settings->brokerId ?? ''),
            ),
        ];
    }

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials
    {
        return Money3::make($payload);
    }
}
