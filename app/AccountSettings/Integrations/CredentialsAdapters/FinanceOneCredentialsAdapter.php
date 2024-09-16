<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\CredentialsAdapters;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\AccountSettings\Integrations\Data\Responses\FieldOptionData;
use App\AccountSettings\Integrations\Enums\FieldType;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\FinanceOne\Credentials\FinanceOne;
use App\Lenders\Integrations\FinanceOne\Enum\Aggregator;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;

final readonly class FinanceOneCredentialsAdapter implements AdaptsCredentials
{
    public function toFields(ConnectorType $connectorType, ?Connector $connector = null): array
    {
        return [
            new FieldData(
                type: FieldType::Email,
                label: 'Broker ID',
                name: 'broker-id',
                value: $connector->settings->brokerId ?? '',
            ),
            new FieldData(
                type: FieldType::Select,
                label: 'Aggregator',
                name: 'aggregator',
                value: $connector->settings->aggregator->value ?? '',
                options: collect(Aggregator::options())->map(fn ($value, $key) => new FieldOptionData(
                    label: $key,
                    value: $value,
                ))->values()->all(),
            ),
        ];
    }

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials
    {
        return FinanceOne::make($payload);
    }
}
