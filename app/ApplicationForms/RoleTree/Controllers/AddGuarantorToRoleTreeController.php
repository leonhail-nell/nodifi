<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\ApplicationForms\RoleTree\Requests\AddSpvToRoleTreeRequest as AddGuarantorToRoleTreeRequest;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class AddGuarantorToRoleTreeController extends RoleTreeController
{
    public function __invoke(AddGuarantorToRoleTreeRequest $request, Application $application)
    {
        $part = AddApplicationPart::make($application)
            ->add($this->saveBusinessFromRequest(
                business: $request->input('selectExisting') ? Business::firstWhere('id', $request->input('businessId')) : null,
                application: $application,
                request: $request,
            ))
            ->toLoan()
            ->as(Kinds\Part::guarantor())
            ->save();

        BusinessAddedToRoleTree::dispatch($application, $part);

        if ($request->has('purpose')) {
            $part->update([
                'metadata->purpose' => $request->input('purpose') ?: '',
            ]);
        }

        return NodeData::from($part);
    }
}
