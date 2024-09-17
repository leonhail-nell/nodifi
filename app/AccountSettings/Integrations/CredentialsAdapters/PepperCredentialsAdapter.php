<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\CredentialsAdapters;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\AccountSettings\Integrations\Enums\FieldType;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Pepper\Credentials\Pepper;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;

final readonly class PepperCredentialsAdapter implements AdaptsCredentials
{
    public function toFields(ConnectorType $connectorType, ?Connector $connector = null): array
    {
        return [
            new FieldData(
                type: FieldType::Email,
                label: 'Loan Writer Email',
                name: 'loan-writer',
                value: $connector->settings->loanWriter ?? '',
            ),
            new FieldData(
                type: FieldType::Text,
                label: 'Merchant ID',
                name: 'merchant',
                value: (string) ($connector->settings->merchant ?? ''),
            ),
        ];
    }

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials
    {
        return Pepper::make($payload);
    }
}
