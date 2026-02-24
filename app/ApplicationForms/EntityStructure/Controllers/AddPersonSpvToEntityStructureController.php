<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Controllers;

use App\ApplicationForms\EntityStructure\Actions\AddPersonToEntityStructure;
use App\ApplicationForms\EntityStructure\Requests\AddRootPersonToEntityStructureRequest;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Enums\ApplicableEntityType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use Illuminate\Validation\ValidationException;

final readonly class AddPersonSpvToEntityStructureController
{
    public function __invoke(
        AddRootPersonToEntityStructureRequest $request,
        Application $application,
        AddPersonToEntityStructure $addPersonToEntityStructure,
    ) {
        try {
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
                duplicateChecked: $request->boolean('duplicateChecked'),
                purpose: $request->input('purpose'),
            ));
        } catch (UnacknowledgedDuplicateIndividualException) {
            throw ValidationException::withMessages([
                'duplicateChecked' => 'You must acknowledge duplicates before creating an individual.',
            ]);
        }
    }
}
