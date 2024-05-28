<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Controllers;

use App\AccountSettings\Integrations\Data\UserConnectorsData;
use App\Enums\ApiGroup;
use App\Models\Application\ConnectorType;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Request;

class GetUserConnectorsController
{
    #[Operation('Get User Connectors')]
    #[Tag(ApiGroup::AccountSettings->value)]
    #[Response(UserConnectorsData::class)]
    public function __invoke(
        Request $request,
    ) {
        return UserConnectorsData::fromUserConnectors(
            connectorTypes: ConnectorType::active()->orderBy('name')->get(),
            connectors: $request->user()->ownedConnectors,
        );
    }
}
