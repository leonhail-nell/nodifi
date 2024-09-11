<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Actions;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\User;

/**
 * BOOP
 * BOOP
 * BOOP
 */
class AddUserConnector
{
    public function __invoke(
        User $user,
        ConnectorType $connectorType,
        array $settings,
    ) {
        return $user->ownedConnectors()->save(
            Connector::make([
                'settings' => $connectorType->makeCredentials($settings),
            ])->type()->associate($connectorType)
        );
    }
}
