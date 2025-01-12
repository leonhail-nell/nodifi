<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Http\Controllers;

use App\AccountSettings\Integrations\Actions\SaveCredentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Models\Application\ConnectorType;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SaveIntegrationController
{
    public function __invoke(
        Request $request,
        ConnectorType $connectorType,
        SaveCredentials $saveCredentials,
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

        $saveCredentials(
            user: $user,
            connectorType: $connectorType,
            settings: $request->all(),
        );

        return response()->noContent();
    }
}
