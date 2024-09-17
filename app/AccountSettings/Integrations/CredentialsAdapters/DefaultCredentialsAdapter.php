<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\CredentialsAdapters;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\AccountSettings\Integrations\Enums\FieldType;
use App\Lenders\Credentials\Credentials;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Str;

readonly class DefaultCredentialsAdapter implements AdaptsCredentials
{
    public function toFields(ConnectorType $connectorType, ?Connector $connector = null): array
    {
        $credentials = $connector?->settings;

        $fields = call_user_func_array([Credentials::forConnectorType($connectorType), 'fields'], []);

        $attributes = call_user_func_array([Credentials::forConnectorType($connectorType), 'attributes'], []);

        return collect($fields)
            ->map(fn (string $field) => new FieldData(
                type: FieldType::Password,
                label: $attributes[$field] ?? Str::of($field)->replace('-', ' ')->title()->toString(),
                name: $field,
                isSecured: true,
            ))
            ->all();
    }

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials
    {
        $class = Credentials::forConnectorType($connectorType);

        return $class::make($payload);
    }
}
