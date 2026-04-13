<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Requests\AddIndividualEntityToRoleTreeRequest as AddIndividualGuarantorToRoleTreeRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class AddIndividualGuarantorToRoleTreeController extends RoleTreeController
{
    public function __invoke(AddIndividualGuarantorToRoleTreeRequest $request, Application $application)
    {
        $part = AddApplicationPart::make($application)
            ->add($this->savePersonFromRequest(
                person: $request->input('selectExisting') ? Person::where('id', $request->input('personId'))->firstOrFail() : null,
                application: $application,
                request: $request,
            ))
            ->toLoan()
            ->as(Kinds\Part::guarantor())
            ->save();

        if ($request->has('purpose')) {
            $part->update([
                'metadata->purpose' => $request->input('purpose') ?: '',
            ]);
        }

        return NodeData::from($part);
    }
}
