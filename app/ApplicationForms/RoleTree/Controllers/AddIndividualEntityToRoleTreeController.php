<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Requests\AddIndividualEntityToRoleTreeRequest;
use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class AddIndividualEntityToRoleTreeController extends RoleTreeController
{
    public function __invoke(
        AddIndividualEntityToRoleTreeRequest $request,
        Application $application,
        CreateEntityScorecard $createEntityScorecard,
    ) {
        $part = AddApplicationPart::make($application)
            ->add($personSpv = $this->savePersonFromRequest(
                person: $request->input('selectExisting') ? Person::where('id', $request->input('personId'))->firstOrFail() : null,
                application: $application,
                request: $request,
            ))
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        if ($request->has('purpose')) {
            $part->update([
                'metadata->purpose' => $request->input('purpose') ?: '',
            ]);
        }

        $createEntityScorecard->__invoke($personSpv->refresh());

        return NodeData::from($part);
    }
}
