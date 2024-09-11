<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Http\Controllers;

use App\Enums\ApiGroup;
use App\Models\Application\ConnectorType;
use App\OpenApi\Attributes;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DeleteIntegrationController
{
    #[Attributes\Operation('Delete Integration')]
    #[Attributes\Tag(ApiGroup::AccountSettings->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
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
