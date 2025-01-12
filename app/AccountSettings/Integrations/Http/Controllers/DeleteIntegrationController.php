<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Http\Controllers;

use App\Models\Application\ConnectorType;
use Illuminate\Http\Request;

class DeleteIntegrationController
{
    public function __invoke(
        Request $request,
        ConnectorType $connectorType,
    ) {
        $request
            ->user()
            ->ownedConnectors
            ->filter->isType($connectorType)
            ->each->delete();

        return response()->noContent();
    }
}
