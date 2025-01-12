<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\PersonEntityData;
use App\ApplicationForms\RoleTree\Requests\GetPeopleRequest;
use App\Models\Application\Application;
use App\Models\Application\Part;

class GetPeopleController
{
    public function __invoke(
        GetPeopleRequest $request,
        Application $application,
    ) {
        $parent = Part::find($request->input('parentPartId'))?->child;

        return PersonEntityData::collection(
            $application
                ->people
                ->reject->detectCyclicDependency($parent)
                ->values()
        );
    }
}
