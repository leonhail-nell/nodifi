<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\ApplicationForms\RoleTree\Requests\AddSpvToRoleTreeRequest;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class AddSpvToRoleTreeController extends RoleTreeController
{
    #[Operation('Add SPV to Role Tree')]
    #[Tag(ApiGroup::RoleTree->value)]
    #[Response(NodeData::class, status: HttpResponse::HTTP_CREATED)]
    public function __invoke(AddSpvToRoleTreeRequest $request, Application $application)
    {
        $part = AddApplicationPart::make($application)
            ->add($this->saveBusinessFromRequest(
                business: $request->selectExisting ? Business::findOrFail($request->businessId) : null,
                application: $application,
                request: $request,
            ))
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        BusinessAddedToRoleTree::dispatch($application, $part);

        if ($request->has('purpose')) {
            $part->update([
                'metadata->purpose' => $request->purpose ?: '',
            ]);
        }

        return NodeData::from($part);
    }
}
