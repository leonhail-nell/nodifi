<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\ApplicationForms\RoleTree\Requests\AddBusinessToRoleTreeRequest;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class AddBusinessToRoleTreeController extends RoleTreeController
{
    public function __invoke(
        AddBusinessToRoleTreeRequest $request,
        Application $application,
        Part $part,
    ) {
        $part = AddApplicationPart::make($application)
            ->add($this->saveBusinessFromRequest(
                business: $request->input('selectExisting') ? Business::findOrFail($request->input('businessId')) : null,
                application: $application,
                request: $request,
            ))
            ->to($part->child)
            ->as(Kinds\Part::from($request->input('partKindId')))
            ->save();

        BusinessAddedToRoleTree::dispatch($application, $part);

        return NodeData::from($part);
    }
}
