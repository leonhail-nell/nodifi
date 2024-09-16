<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Http\Controllers;

use App\AccountSettings\Integrations\Data\Responses\IntegrationData;
use App\AccountSettings\Integrations\Data\Responses\IntegrationIndexData;
use App\Enums\ApiGroup;
use App\Models\Application\ConnectorType;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Request;

class GetIntegrationsController
{
    #[Operation('Get Integrations')]
    #[Tag(ApiGroup::AccountSettings->value)]
    #[Response(IntegrationData::class, isCollection: true)]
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
