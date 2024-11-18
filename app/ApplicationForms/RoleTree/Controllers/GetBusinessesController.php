<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\BusinessEntityData;
use App\ApplicationForms\RoleTree\Requests\GetBusinessesRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetBusinessesController
{
    #[Operation('Get Attachable Businesses')]
    #[Tag(ApiGroup::ApplicationFormsRoleTree->value)]
    #[Request(GetBusinessesRequest::class)]
    #[Response(BusinessEntityData::class)]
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
