<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Actions;

use App\Lenders\Credentials\Credentials;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\User;
use Illuminate\Validation\ValidationException;

final readonly class SaveCredentials
{
    public function __construct(
        private ResolveCredentialsAdapter $resolveAdapter,
    ) {}

    public function __invoke(User $user, ConnectorType $connectorType, array $settings): void
    {
        $credentials = $this
            ->resolveAdapter->__invoke(
                class: Credentials::forConnectorType($connectorType)
            )
            ->toCredentials(
                connectorType: $connectorType,
                payload: $settings
            );

        $this->testCredentials($credentials);

        Connector::updateOrInsert([
            'owner_user_id' => $user->id,
            'connector_type_id' => $connectorType->id,
        ], [
            'owner_user_id' => $user->id,
            'connector_type_id' => $connectorType->id,
            'settings' => $credentials,
        ]);
    }

    private function testCredentials(Credentials $credentials): void
    {
        throw_unless(
            $credentials->makeTester()->test(),
            ValidationException::withMessages([
                'settings' => 'The provided lender credentials could not be used to connect to the lender. Please ensure the credentials are valid.',
            ])
        );
    }
}
