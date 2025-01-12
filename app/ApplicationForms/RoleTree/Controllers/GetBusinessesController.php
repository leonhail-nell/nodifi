<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\BusinessEntityData;
use App\ApplicationForms\RoleTree\Requests\GetBusinessesRequest;
use App\Models\Application\Application;
use App\Models\Application\Part;

class GetBusinessesController
{
    public function __invoke(
        GetBusinessesRequest $request,
        Application $application,
    ) {
        $parent = Part::find($request->input('parentPartId'))?->child;

        return BusinessEntityData::collection(
            $application
                ->businesses
                ->reject(fn ($business) => is_null($business->kind_id))
                ->reject->detectCyclicDependency($parent)
                ->values()
        );
    }
}
