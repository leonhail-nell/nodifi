<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Controllers;

use App\AccountSettings\Integrations\Requests\DeleteConnectorRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Connector;
use App\OpenApi\Attributes;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class DeleteUserConnectorController
{
    #[Operation('Delete User Connector')]
    #[Tag(ApiGroup::AccountSettings->value)]
    #[Attributes\Request(DeleteConnectorRequest::class)]
    #[Response(status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(
        DeleteConnectorRequest $request,
        Connector $connector,
    ) {
        $connector->delete();

        return response(status: HttpResponse::HTTP_NO_CONTENT);
    }
}
