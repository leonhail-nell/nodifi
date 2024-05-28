<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Controllers;

use App\AccountSettings\Integrations\Requests\UpdateConnectorRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Connector;
use App\OpenApi\Attributes;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class UpdateUserConnectorController
{
    #[Operation('Update User Connector')]
    #[Tag(ApiGroup::AccountSettings->value)]
    #[Attributes\Request(UpdateConnectorRequest::class)]
    #[Response(status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(
        UpdateConnectorRequest $request,
        Connector $connector,
    ) {
        $connector->update([
            'settings' => $connector->type->makeCredentials($request->input('settings')),
        ]);

        return response(status: HttpResponse::HTTP_NO_CONTENT);
    }
}
