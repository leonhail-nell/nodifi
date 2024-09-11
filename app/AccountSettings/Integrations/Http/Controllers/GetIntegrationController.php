<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Http\Controllers;

use App\AccountSettings\Integrations\Actions\ResolveCredentialsAdapter;
use App\AccountSettings\Integrations\Data\Responses\IntegrationData;
use App\Enums\ApiGroup;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Models\Application\ConnectorType;
use App\OpenApi\Attributes;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GetIntegrationController
{
    #[Attributes\Operation('Get Integration')]
    #[Attributes\Tag(ApiGroup::AccountSettings->value)]
    #[Attributes\Response(IntegrationData::class)]
    public function __invoke(
        Request $request,
        ConnectorType $connectorType,
        ResolveCredentialsAdapter $resolveAdapter,
    ) {
        throw_if(
            ($user = $request->user())
                ->ownedConnectors
                ->filter->isType($connectorType)
                ->count() > 1,
            CredentialsException::multipleCredentialsFound($user, $connectorType)
        );

        abort_unless(
            $connectorType->active,
            Response::HTTP_NOT_FOUND
        );

        return IntegrationData::fromUserAndConnectorTypeAndAdapter(
            user: $request->user(),
            connectorType: $connectorType,
            adapter: $resolveAdapter(Credentials::forConnectorType($connectorType)),
        );
    }
}
