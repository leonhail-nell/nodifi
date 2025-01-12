<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Http\Controllers;

use App\AccountSettings\Integrations\Data\Responses\IntegrationIndexData;
use App\Models\Application\ConnectorType;
use Illuminate\Http\Request;

class GetIntegrationsController
{
    public function __invoke(Request $request)
    {
        return ConnectorType::active()
            ->orderBy('name')
            ->get()
            ->map(fn (ConnectorType $connectorType) => IntegrationIndexData::fromConnectorType(
                user: $request->user(),
                connectorType: $connectorType
            ));
    }
}
