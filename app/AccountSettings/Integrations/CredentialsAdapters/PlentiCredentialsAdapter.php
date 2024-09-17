<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\CredentialsAdapters;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\AccountSettings\Integrations\Enums\FieldType;
use App\Enums\ConnectorTypeSlug;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Plenti\Credentials\Secured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;

final readonly class PlentiCredentialsAdapter implements AdaptsCredentials
{
    public function toFields(ConnectorType $connectorType, ?Connector $connector = null): array
    {
        $partnerIdFieldName = $connectorType->slug === ConnectorTypeSlug::PlentiSecured->value
            ? 'Secured Partner ID'
            : 'Unsecured Partner ID';

        return [
            new FieldData(
                type: FieldType::Text,
                label: $partnerIdFieldName,
                name: 'partner-id',
                value: $connector->settings->partnerId ?? '',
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
        $class = $connectorType->slug === ConnectorTypeSlug::PlentiSecured->value
            ? Secured::class
            : Unsecured::class;

        return $class::make($payload);
    }
}
