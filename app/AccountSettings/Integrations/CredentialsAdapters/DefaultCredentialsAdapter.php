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

        return collect($fields)
            ->map(fn (string $field) => new FieldData(
                type: FieldType::Password,
                label: Str::of($field)->replace('-', ' ')->title()->toString(),
                name: $field,
                value: $this->getValue($credentials, $field),
            ))
            ->all();
    }

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials
    {
        $class = Credentials::forConnectorType($connectorType);

        return $class::make($payload);
    }

    private function getValue(?Credentials $credentials, $field): string
    {
        // We attempt to get the value of the field out of the credentials
        // object here. There are many ways this could go wrong, so we
        // catch the errors and simply default to an empty string.
        return rescue(
            fn () => (string) $credentials?->{Str::of($field)->replace('-', '_')->camel()->toString()} ?: '',
            ''
        );
    }
}
