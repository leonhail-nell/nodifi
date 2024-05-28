<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Controllers;

use App\AccountSettings\Integrations\Actions\AddUserConnector;
use App\AccountSettings\Integrations\Requests\AddConnectorRequest;
use App\Enums\ApiGroup;
use App\OpenApi\Attributes;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class AddUserConnectorController
{
    #[Operation('Add User Connector')]
    #[Tag(ApiGroup::AccountSettings->value)]
    #[Attributes\Request(AddConnectorRequest::class)]
    #[Response(status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(
        AddConnectorRequest $request,
        AddUserConnector $addUserConnector,
    ) {
        $addUserConnector(
            user: $request->user(),
            connectorType: $request->connectorType(),
            settings: $request->input('settings'),
        );

        return response(status: HttpResponse::HTTP_NO_CONTENT);
    }
}
