<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Integrations\GetConnectorTypes;
use App\Data\Integrations\Connector;
use App\Enums\NotificationType;
use App\Http\Requests\Api\DeleteConnectorRequest;
use App\Http\Requests\Api\StoreConnectorRequest;
use App\Http\Requests\Api\UpdateConnectorRequest;
use App\Http\Resources\Lenders\Connector as ConnectorResource;
use App\Models\Application\Connector as ConnectorModel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class IntegrationsPageController
{
    public function index(Request $request, GetConnectorTypes $getConnectorTypes)
    {
        return Inertia::render('Settings/IntegrationsPage', [
            'connectorTypes' => $getConnectorTypes(),
            'userConnectors' => Connector::collection($request->user()->ownedConnectors),
        ]);
    }

    public function store(StoreConnectorRequest $request)
    {
        ConnectorResource::make(
            $request->user()->ownedConnectors()->save(
                ConnectorModel::make([
                    'settings' => $request->connectorType()->makeCredentials($request->input('settings')),
                ])->type()->associate($request->connectorType())
            )
        );

        return redirect(route('inertia.settings.integrations.index'))->withNotification(
            NotificationType::Success,
            'Credentials Added.',
            'The integration credentials were successfully added.'
        );
    }

    public function destroy(DeleteConnectorRequest $request, ConnectorModel $connector)
    {
        $connector->delete();

        return redirect(route('inertia.settings.integrations.index'))->withNotification(
            NotificationType::Success,
            'Credentials Deleted.',
            'The integration credentials were successfully deleted.'
        );
    }

    public function update(UpdateConnectorRequest $request, ConnectorModel $connector)
    {
        $connector->update([
            'settings' => $connector->type->makeCredentials($request->input('settings')),
        ]);

        return redirect(route('inertia.settings.integrations.index'))->withNotification(
            NotificationType::Success,
            'Credentials Updated.',
            'The integration credentials were successfully updated.'
        );
    }
}
