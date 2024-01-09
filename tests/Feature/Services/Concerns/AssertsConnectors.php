<?php

declare(strict_types=1);

namespace Tests\Feature\Services\Concerns;

use App\Lenders\Credentials\Credentials;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;

trait AssertsConnectors
{
    public function assertConnector(
        Connector $connector,
        ConnectorType $connectorType,
        array $settings,
        $ownerId = null,
    ) {
        $ownerId ??= $this->connectorOwnerId();

        $this->assertEquals($connectorType->id, $connector->connector_type_id);
        $this->assertEquals($ownerId, $connector->owner_user_id);

        // Decrypt the settings and check those too.
        $credentials = Credentials::unlock((string) $connector->settings);

        $this->assertEquals(json_encode($settings), $credentials->toJson());
    }

    protected function connectorOwnerId(): string
    {
        return '1';
    }
}
