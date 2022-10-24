<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Lenders\ConnectorType as ConnectorTypeResource;
use App\Models\Application\ConnectorType;

class ConnectorTypesController
{
    public function index()
    {
        return ConnectorTypeResource::collection(
            ConnectorType::active()->orderBy('name')->get()
        );
    }
}
