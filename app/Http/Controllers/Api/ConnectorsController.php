<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\DeleteConnectorRequest;
use App\Http\Requests\Api\ListConnectorRequest;
use App\Http\Requests\Api\StoreConnectorRequest;
use App\Http\Requests\Api\UpdateConnectorRequest;
use App\Http\Resources\Lenders\Connector as ConnectorResource;
use App\Models\Application\Connector;
use Illuminate\Http\Response;

class ConnectorsController
{
    public function index(ListConnectorRequest $request)
    {
        return ConnectorResource::collection(
            $request->user()->ownedConnectors()->active()->get()
        );
    }

    public function store(StoreConnectorRequest $request)
    {
        return ConnectorResource::make(
            $request->user()->ownedConnectors()->save(
                Connector::make()->forceFill([
                    'connector_type_id' => $request->connectorType()->id,
                    'active' => true,
                    'settings' => $request->connectorType()->makeCredentials($request->input('settings')),
                ])
            )
        );
    }

    public function update(UpdateConnectorRequest $request, Connector $connector): Response
    {
        $connector->update([
            'settings' => $connector->type->makeCredentials($request->input('settings')),
        ]);

        return response()->noContent(Response::HTTP_OK);
    }

    public function destroy(DeleteConnectorRequest $request, Connector $connector): Response
    {
        $connector->delete();

        return response()->noContent();
    }
}
