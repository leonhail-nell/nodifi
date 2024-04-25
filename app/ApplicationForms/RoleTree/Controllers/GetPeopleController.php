<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\RoleTree\Data\Responses\PersonEntityData;
use App\ApplicationForms\RoleTree\Requests\GetPeopleRequest;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetPeopleController
{
    #[Operation('Get Attachable People')]
    #[Tag(ApiGroup::RoleTree->value)]
    #[Request(GetPeopleRequest::class)]
    #[Response(PersonEntityData::class)]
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
