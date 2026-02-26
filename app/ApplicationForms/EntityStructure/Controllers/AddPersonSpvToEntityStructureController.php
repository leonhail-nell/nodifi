<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Controllers;

use App\ApplicationForms\EntityStructure\Actions\AddPersonToEntityStructure;
use App\ApplicationForms\EntityStructure\Requests\AddRootPersonToEntityStructureRequest;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Enums\ApplicableEntityType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;

final readonly class AddPersonSpvToEntityStructureController
{
    public function __invoke(
        AddRootPersonToEntityStructureRequest $request,
        Application $application,
        AddPersonToEntityStructure $addPersonToEntityStructure,
    ) {
        return NodeData::from($addPersonToEntityStructure->__invoke(
            application: $application,
            authenticatedUser: $request->authenticatedUser(),
            firstName: $request->input('firstName'),
            lastName: $request->input('lastName'),
            mobile: $request->input('phone'),
            email: $request->input('email'),
            partKind: Kinds\Part::specialPurposeVehicle(),
            applicableEntityType: $request->enum('applicableEntityType', ApplicableEntityType::class),
            entityId: $request->input('entityId'),
            purpose: $request->input('purpose'),
        ));
    }
}
